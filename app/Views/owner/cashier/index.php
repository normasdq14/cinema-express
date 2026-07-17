<?= $this->extend('layouts/owner') ?>
<?= $this->section('content') ?>

<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-white flex items-center gap-3">
            <span class="w-10 h-10 bg-primary/20 text-primary rounded-xl flex items-center justify-center"><i class="fa-solid fa-cash-register"></i></span>
            Cashier POS
        </h1>
        <p class="text-zinc-600 text-sm mt-1">Walk-in ticket sales — <?= date('l, d M Y') ?></p>
    </div>
    <form method="GET" class="flex gap-2 items-end">
        <div>
            <label class="block text-xs font-medium text-zinc-600 mb-1">Cinema Location</label>
            <select name="cinema_id" onchange="this.form.submit()" class="bg-card border border-zinc-700 text-sm text-zinc-500 rounded-lg px-3 py-2 focus:outline-none focus:ring-1 focus:ring-primary transition-colors min-w-[200px]">
                <option value="">All Cinemas</option>
                <?php foreach ($cinemas as $c): ?>
                    <option value="<?= $c->id ?>" <?= ($cinemaId ?? '') == $c->id ? 'selected' : '' ?>><?= esc($c->name) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </form>
</div>
<?php if (empty($schedules)): ?>
    <div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-2xl p-16 text-center">
        <i class="fa-solid fa-film-simple text-5xl text-zinc-700 mb-4"></i>
        <h3 class="text-xl font-bold text-white mb-2">No Active Schedules Today</h3>
        <p class="text-zinc-600">There are no showtimes available for today. Check the Schedule Manager to add new showtimes.</p>
    </div>
<?php else: ?>
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
        <?php foreach ($schedules as $sch): ?>
            <?php
                $isPast = strtotime($sch->show_date . ' ' . $sch->start_time) < time();
            ?>
            <div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-2xl overflow-hidden hover:border-zinc-700 transition-all group <?= $isPast ? 'opacity-50' : '' ?>">
                <div class="flex gap-4 p-5">
                    <div class="w-20 h-28 rounded-lg overflow-hidden bg-card shrink-0">
                        <img src="<?= base_url('uploads/posters/' . $sch->poster) ?>" alt="" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </div>
                    <div class="flex-1 min-w-0">
                        <h3 class="font-bold text-white truncate text-lg"><?= esc($sch->movie_title) ?></h3>
                        <div class="text-sm text-zinc-600 space-y-1.5 mt-2">
                            <p class="flex items-center gap-2"><i class="fa-solid fa-location-dot w-4 text-zinc-600"></i> <?= esc($sch->cinema_name) ?></p>
                            <p class="flex items-center gap-2"><i class="fa-solid fa-door-open w-4 text-zinc-600"></i> <?= esc($sch->studio_name) ?></p>
                            <p class="flex items-center gap-2"><i class="fa-solid fa-clock w-4 text-zinc-600"></i> <span class="text-white font-bold"><?= date('H:i', strtotime($sch->start_time)) ?></span> WIB</p>
                        </div>
                    </div>
                </div>
                <div class="border-t border-zinc-800 px-5 py-4 flex items-center justify-between bg-card/50">
                    <p class="text-primary font-bold text-lg">Rp <?= number_format($sch->price, 0, ',', '.') ?></p>
                    <?php if (!$isPast): ?>
                        <button type="button" onclick="openSeatModal(<?= $sch->id ?>, '<?= esc($sch->movie_title) ?>', '<?= date('H:i', strtotime($sch->start_time)) ?>', '<?= esc($sch->studio_name) ?>', <?= $sch->price ?>)"
                                class="bg-primary hover:bg-red-700 text-white text-sm font-bold py-2 px-5 rounded-xl transition-all shadow shadow-primary/20">
                            <i class="fa-solid fa-ticket mr-1.5"></i> Sell Ticket
                        </button>
                    <?php else: ?>
                        <span class="text-zinc-600 text-sm font-medium">Showtime Passed</span>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<!-- Seat Selection Modal -->
<div id="seatModal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-black/80 backdrop-blur-sm" onclick="closeSeatModal()"></div>
    <div class="relative max-w-5xl mx-auto mt-8 h-[calc(100vh-4rem)] flex flex-col">
        <div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-2xl shadow-2xl flex flex-col overflow-hidden h-full">
            <!-- Modal Header -->
            <div class="flex items-center justify-between px-6 py-4 border-b border-zinc-800 bg-card/70 shrink-0">
                <div>
                    <h2 class="text-lg font-bold text-white" id="modal-title">Select Seats</h2>
                    <p class="text-sm text-zinc-600" id="modal-subtitle"></p>
                </div>
                <button onclick="closeSeatModal()" class="w-10 h-10 rounded-full bg-card hover:bg-card text-zinc-600 flex items-center justify-center transition-colors">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <!-- Modal Body -->
            <div class="flex-1 overflow-y-auto p-6" id="seat-container">
                <div class="flex items-center justify-center h-full">
                    <div class="text-center text-zinc-600">
                        <i class="fa-solid fa-spinner fa-spin text-3xl mb-3"></i>
                        <p>Loading seats...</p>
                    </div>
                </div>
            </div>
            <!-- Modal Footer: Payment -->
            <div class="border-t border-zinc-800 px-6 py-4 bg-card/70 shrink-0" id="payment-section" style="display:none;">
                <div class="flex flex-col sm:flex-row items-center gap-4">
                    <div class="flex-1 flex items-center gap-6">
                        <div>
                            <span class="text-xs text-zinc-600 uppercase tracking-wider font-bold">Seats</span>
                            <p class="text-white font-bold text-lg" id="pos-seats-label">-</p>
                        </div>
                        <div>
                            <span class="text-xs text-zinc-600 uppercase tracking-wider font-bold">Total</span>
                            <p class="text-primary font-bold text-xl" id="pos-total">Rp 0</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div>
                            <label class="block text-xs text-zinc-600 font-bold uppercase tracking-wider mb-1">Cash Received</label>
                            <input type="number" id="cash-received" min="0" placeholder="0" class="w-40 px-3 py-2.5 bg-card border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary font-mono text-right">
                        </div>
                        <button type="button" id="btn-process-payment" onclick="processPayment()" disabled
                                class="bg-green-600 hover:bg-green-700 disabled:opacity-50 disabled:cursor-not-allowed text-white font-bold py-2.5 px-6 rounded-xl transition-all mt-5 whitespace-nowrap">
                            <i class="fa-solid fa-check mr-1.5"></i> Process Payment
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Success Modal -->
<div id="successModal" class="fixed inset-0 z-[60] hidden">
    <div class="absolute inset-0 bg-black/80 backdrop-blur-sm"></div>
    <div class="relative max-w-md mx-auto mt-32">
        <div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-2xl shadow-2xl p-8 text-center">
            <div class="w-20 h-20 bg-green-500/20 text-green-500 rounded-full flex items-center justify-center text-4xl mx-auto mb-4">
                <i class="fa-solid fa-check"></i>
            </div>
            <h2 class="text-2xl font-bold text-white mb-2">Payment Successful!</h2>
            <p class="text-zinc-600 mb-2">Booking Code:</p>
            <p class="text-xl font-mono font-bold text-white bg-card px-4 py-2 rounded-lg inline-block mb-4" id="success-booking-code">-</p>
            <div class="space-y-2 text-sm text-zinc-600 mb-6">
                <p>Total: <span class="text-white font-bold" id="success-total">-</span></p>
                <p>Cash: <span class="text-white font-bold" id="success-cash">-</span></p>
                <p class="text-xl">Change: <span class="text-green-400 font-bold" id="success-change">-</span></p>
            </div>
            <div class="flex gap-3">
                <a id="btn-print-receipt" href="#" target="_blank" class="flex-1 bg-card hover:bg-card border border-zinc-700 text-white font-medium py-3 rounded-xl transition-colors">
                    <i class="fa-solid fa-print mr-2"></i> Print
                </a>
                <button onclick="closeSuccessAndRefresh()" class="flex-1 bg-primary hover:bg-red-700 text-white font-bold py-3 rounded-xl transition-all">
                    Done
                </button>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    let currentScheduleId = 0;
    let currentPrice = 0;
    let posSelectedSeats = [];

    function openSeatModal(scheduleId, movieTitle, time, studio, price) {
        currentScheduleId = scheduleId;
        currentPrice = price;
        posSelectedSeats = [];
        
        $('#modal-title').text(movieTitle);
        $('#modal-subtitle').text(time + ' WIB • ' + studio);
        $('#seatModal').removeClass('hidden');
        $('body').addClass('overflow-hidden');
        $('#payment-section').hide();

        // Fetch seat map via AJAX
        $.ajax({
            url: '<?= base_url('owner/cashier/seat-selection/') ?>' + scheduleId,
            type: 'GET',
            success: function(html) {
                $('#seat-container').html(html);
            },
            error: function() {
                $('#seat-container').html('<p class="text-center text-red-400 py-8">Failed to load seats.</p>');
            }
        });
    }

    function closeSeatModal() {
        $('#seatModal').addClass('hidden');
        $('body').removeClass('overflow-hidden');
    }

    // Delegated click event for dynamically loaded seats
    $(document).on('click', '.pos-seat-selectable', function() {
        const id = $(this).data('id');
        const label = $(this).data('label');

        if ($(this).hasClass('bg-primary')) {
            $(this).removeClass('bg-primary border-primary text-white').addClass('bg-card border-zinc-700 text-zinc-500');
            posSelectedSeats = posSelectedSeats.filter(s => s.id !== id);
        } else {
            if (posSelectedSeats.length >= 10) {
                alert('Max 10 tickets per transaction.');
                return;
            }
            $(this).addClass('bg-primary border-primary text-white').removeClass('bg-card border-zinc-700 text-zinc-500');
            posSelectedSeats.push({id: id, label: label});
        }
        updatePosFooter();
    });

    function updatePosFooter() {
        const count = posSelectedSeats.length;
        if (count > 0) {
            $('#payment-section').show();
            $('#pos-seats-label').text(posSelectedSeats.map(s => s.label).join(', '));
            const total = count * currentPrice;
            $('#pos-total').text('Rp ' + total.toLocaleString('id-ID'));
            $('#cash-received').val('').attr('min', total);
        } else {
            $('#payment-section').hide();
        }
    }

    // Enable process button when cash is enough
    $('#cash-received').on('input', function() {
        const total = posSelectedSeats.length * currentPrice;
        const cash = parseFloat($(this).val()) || 0;
        $('#btn-process-payment').prop('disabled', cash < total);
    });

    function processPayment() {
        const total = posSelectedSeats.length * currentPrice;
        const cash = parseFloat($('#cash-received').val()) || 0;
        if (cash < total) {
            alert('Insufficient cash!');
            return;
        }

        const seatIds = posSelectedSeats.map(s => s.id);
        
        $('#btn-process-payment').prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin mr-1.5"></i> Processing...');

        $.ajax({
            url: '<?= base_url('owner/cashier/process-payment') ?>',
            type: 'POST',
            data: {
                schedule_id: currentScheduleId,
                seat_ids: seatIds,
                cash_received: cash,
                '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
            },
            success: function(res) {
                if (res.success) {
                    closeSeatModal();
                    showSuccess(res.data);
                } else {
                    alert(res.message || 'Payment failed.');
                    $('#btn-process-payment').prop('disabled', false).html('<i class="fa-solid fa-check mr-1.5"></i> Process Payment');
                }
            },
            error: function() {
                alert('Network error. Please try again.');
                $('#btn-process-payment').prop('disabled', false).html('<i class="fa-solid fa-check mr-1.5"></i> Process Payment');
            }
        });
    }

    function showSuccess(data) {
        $('#success-booking-code').text(data.booking_code);
        $('#success-total').text('Rp ' + parseFloat(data.total_price).toLocaleString('id-ID'));
        $('#success-cash').text('Rp ' + parseFloat(data.cash_received).toLocaleString('id-ID'));
        $('#success-change').text('Rp ' + parseFloat(data.change).toLocaleString('id-ID'));
        $('#btn-print-receipt').attr('href', '<?= base_url('owner/cashier/receipt/') ?>' + data.booking_code);
        $('#successModal').removeClass('hidden');
    }

    function closeSuccessAndRefresh() {
        $('#successModal').addClass('hidden');
        location.reload();
    }
</script>
<?= $this->endSection() ?>
