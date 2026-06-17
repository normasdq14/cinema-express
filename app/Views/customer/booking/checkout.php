<?= $this->extend('layouts/customer') ?>
<?= $this->section('content') ?>

<div class="max-w-4xl mx-auto px-4 py-8">
    <div class="flex items-center gap-3 mb-8">
        <a href="<?= base_url('customer/booking/seat-selection/' . $schedule->id) ?>" class="w-10 h-10 rounded-full bg-zinc-800 flex items-center justify-center text-white hover:bg-zinc-700 transition-colors">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <h1 class="text-2xl font-bold text-white">Checkout</h1>
    </div>

    <?= $this->include('components/alert') ?>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        
        <!-- Left: Details -->
        <div class="md:col-span-2 space-y-6">
            
            <!-- Movie Info -->
            <div class="bg-card border border-zinc-800 rounded-2xl p-6 flex gap-6">
                <img src="<?= base_url('uploads/posters/' . $schedule->movie->poster) ?>" alt="Poster" class="w-24 h-36 object-cover rounded-lg shadow-lg">
                <div>
                    <h2 class="text-xl font-bold text-white mb-2"><?= esc($schedule->movie->title) ?></h2>
                    <p class="text-zinc-400 text-sm mb-1"><i class="fa-solid fa-location-dot w-5"></i> <?= esc($schedule->cinema->name) ?></p>
                    <p class="text-zinc-400 text-sm mb-1"><i class="fa-solid fa-door-open w-5"></i> <?= esc($schedule->studio->name) ?></p>
                    <p class="text-zinc-400 text-sm mb-1"><i class="fa-solid fa-calendar-days w-5"></i> <?= date('D, d M Y', strtotime($schedule->show_date)) ?></p>
                    <p class="text-zinc-400 text-sm"><i class="fa-solid fa-clock w-5"></i> <?= date('H:i', strtotime($schedule->start_time)) ?> WIB</p>
                </div>
            </div>

            <!-- Seats Info -->
            <div class="bg-card border border-zinc-800 rounded-2xl p-6">
                <h3 class="font-bold text-white mb-4 border-b border-zinc-800 pb-3">Selected Seats</h3>
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
                    <?php foreach($selectedSeats as $seat): ?>
                        <div class="bg-zinc-900 border border-zinc-700 rounded-lg p-3 text-center">
                            <span class="block text-xl font-bold text-white"><?= esc($seat->seat_row . $seat->seat_number) ?></span>
                            <span class="text-[10px] uppercase tracking-wider text-zinc-500"><?= esc($seat->type) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

        </div>

        <!-- Right: Payment Summary -->
        <div class="space-y-6">
            <div class="bg-card border border-zinc-800 rounded-2xl p-6">
                <h3 class="font-bold text-white mb-4 border-b border-zinc-800 pb-3">Payment Summary</h3>
                
                <div class="space-y-3 mb-6">
                    <div class="flex justify-between text-sm">
                        <span class="text-zinc-400">Ticket Price</span>
                        <span class="text-white">Rp <?= number_format($schedule->price, 0, ',', '.') ?> x <?= $totalTickets ?></span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-zinc-400">Total Ticket</span>
                        <span class="text-white font-medium">Rp <?= number_format($totalPrice, 0, ',', '.') ?></span>
                    </div>
                    
                    <div id="discount-row" class="flex justify-between text-sm hidden text-green-400">
                        <span>Voucher Discount</span>
                        <span>- Rp <span id="discount-amount">0</span></span>
                    </div>
                </div>

                <!-- Voucher Form -->
                <div class="mb-6 pb-6 border-b border-zinc-800">
                    <label class="block text-xs font-medium text-zinc-400 mb-2">Have a Promo Code?</label>
                    <div class="flex gap-2">
                        <input type="text" id="voucher-input" placeholder="Enter code..." class="w-full px-3 py-2 bg-zinc-900 border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:border-primary uppercase">
                        <button type="button" id="btn-apply-voucher" class="bg-zinc-800 hover:bg-zinc-700 text-white px-4 py-2 rounded-lg text-sm transition-colors border border-zinc-700">Apply</button>
                    </div>
                    <p id="voucher-msg" class="text-xs mt-2 hidden"></p>
                </div>

                <div class="flex justify-between items-center mb-8">
                    <span class="text-zinc-300 font-bold">Total Payment</span>
                    <span class="text-primary font-bold text-2xl">Rp <span id="final-price"><?= number_format($totalPrice, 0, ',', '.') ?></span></span>
                </div>

                <form action="<?= base_url('customer/booking/process') ?>" method="POST" id="process-form">
                    <?= csrf_field() ?>
                    <input type="hidden" name="schedule_id" value="<?= $schedule->id ?>">
                    <?php foreach($selectedSeats as $s): ?>
                        <input type="hidden" name="seat_ids[]" value="<?= $s->id ?>">
                    <?php endforeach; ?>
                    <input type="hidden" name="voucher_code" id="input-voucher-code" value="">

                    <button type="submit" onclick="return confirm('Process booking?')" class="w-full bg-primary hover:bg-red-700 text-white font-bold py-3 px-4 rounded-xl shadow-[0_5px_15px_rgba(229,9,20,0.3)] transition-all">
                        Pay Now
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    const basePrice = <?= $totalPrice ?>;

    $('#btn-apply-voucher').click(function() {
        const code = $('#voucher-input').val().trim();
        const msgEl = $('#voucher-msg');
        
        if (!code) return;

        // Reset
        msgEl.removeClass('text-green-400 text-red-400').addClass('text-zinc-400').text('Checking...').show();
        
        $.ajax({
            url: '<?= base_url('customer/booking/api-check-voucher') ?>',
            type: 'POST',
            data: {
                code: code,
                amount: basePrice,
                '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
            },
            success: function(res) {
                if(res.success) {
                    msgEl.removeClass('text-zinc-400 text-red-400').addClass('text-green-400').text('Voucher applied successfully!');
                    
                    const disc = res.data.discount_amount;
                    const final = res.data.final_price;
                    
                    $('#discount-amount').text(disc.toLocaleString('id-ID'));
                    $('#final-price').text(final.toLocaleString('id-ID'));
                    $('#discount-row').removeClass('hidden');
                    $('#input-voucher-code').val(code);
                    $('#voucher-input').prop('readonly', true).addClass('bg-zinc-800 text-zinc-500');
                    $('#btn-apply-voucher').prop('disabled', true).addClass('opacity-50');
                } else {
                    msgEl.removeClass('text-zinc-400 text-green-400').addClass('text-red-400').text(res.message);
                    resetVoucher();
                }
            },
            error: function() {
                msgEl.removeClass('text-zinc-400 text-green-400').addClass('text-red-400').text('Error checking voucher.');
                resetVoucher();
            }
        });
    });

    function resetVoucher() {
        $('#discount-row').addClass('hidden');
        $('#final-price').text(basePrice.toLocaleString('id-ID'));
        $('#input-voucher-code').val('');
    }
</script>
<?= $this->endSection() ?>
