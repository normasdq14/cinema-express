<?= $this->extend('layouts/customer') ?>
<?= $this->section('content') ?>

<div class="max-w-6xl mx-auto px-4 py-8">
    <div class="flex items-center gap-3 mb-8">
        <a href="<?= base_url('movies/show/' . $schedule->movie_id) ?>" class="w-10 h-10 rounded-full bg-zinc-800 flex items-center justify-center text-white hover:bg-zinc-700 transition-colors">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-white"><?= esc($schedule->movie->title) ?></h1>
            <p class="text-zinc-400 text-sm">
                <?= esc($schedule->cinema->name) ?> - <?= esc($schedule->studio->name) ?> | 
                <?= date('D, d M Y', strtotime($schedule->show_date)) ?> | 
                <?= date('H:i', strtotime($schedule->start_time)) ?>
            </p>
        </div>
    </div>

    <?= $this->include('components/alert') ?>

    <div class="flex flex-col lg:flex-row gap-8">
        <!-- Main Seat Map -->
        <div class="flex-1 bg-card border border-zinc-800 rounded-2xl p-6 lg:p-10 shadow-xl overflow-hidden">
            
            <div class="w-full max-w-2xl mx-auto text-center mb-16">
                <div class="h-2 w-full bg-primary/80 mx-auto rounded-t-full shadow-[0_15px_30px_rgba(229,9,20,0.3)]"></div>
                <div class="text-xs font-bold tracking-[0.5em] text-zinc-500 mt-4">SCREEN</div>
            </div>

            <div class="flex flex-col items-center gap-3 overflow-x-auto pb-4 custom-scrollbar">
                <?php foreach ($seatMap as $row => $seats): ?>
                    <div class="flex items-center gap-4 justify-center w-max min-w-full">
                        <div class="w-6 text-zinc-500 font-bold text-sm text-right"><?= esc($row) ?></div>
                        <div class="flex gap-2">
                            <?php foreach ($seats as $seat): ?>
                                <?php 
                                    $isBooked = $seat->is_booked;
                                    $isMaintenance = $seat->status === 'maintenance';
                                    $disabled = $isBooked || $isMaintenance;
                                    
                                    $baseClass = 'relative h-10 border rounded-t-xl rounded-b flex items-center justify-center text-xs font-bold transition-all select-none ';
                                    
                                    if ($seat->type === 'sweetbox') $baseClass .= ' w-20';
                                    else $baseClass .= ' w-10';

                                    if ($isMaintenance) {
                                        $seatClass = $baseClass . ' bg-zinc-800 border-zinc-700 text-zinc-700 cursor-not-allowed';
                                        $title = "Maintenance";
                                    } elseif ($isBooked) {
                                        $seatClass = $baseClass . ' bg-zinc-700 border-zinc-600 text-zinc-500 cursor-not-allowed opacity-50';
                                        $title = "Booked";
                                    } else {
                                        $seatClass = $baseClass . ' bg-zinc-800 border-zinc-600 text-zinc-300 cursor-pointer hover:border-primary seat-selectable';
                                        $title = "Rp " . number_format($schedule->price, 0, ',', '.');
                                    }
                                ?>
                                <div class="<?= $seatClass ?>" 
                                     data-id="<?= $seat->id ?>" 
                                     data-label="<?= esc($row . $seat->seat_number) ?>"
                                     title="<?= $title ?>">
                                    <?= esc($seat->seat_number) ?>
                                    
                                    <?php if($seat->type === 'wheelchair'): ?>
                                        <i class="fa-brands fa-accessible-icon absolute text-[10px] opacity-30 bottom-1"></i>
                                    <?php elseif($seat->type === 'sweetbox'): ?>
                                        <i class="fa-solid fa-heart absolute text-[10px] opacity-30 bottom-1"></i>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="w-6 text-zinc-500 font-bold text-sm text-left"><?= esc($row) ?></div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Legend -->
            <div class="flex flex-wrap justify-center gap-6 mt-12 pt-6 border-t border-zinc-800">
                <div class="flex items-center gap-2">
                    <div class="w-6 h-6 rounded-t bg-zinc-800 border border-zinc-600"></div>
                    <span class="text-sm text-zinc-400">Available</span>
                </div>
                <div class="flex items-center gap-2">
                    <div class="w-6 h-6 rounded-t bg-primary border border-primary"></div>
                    <span class="text-sm text-zinc-400">Selected</span>
                </div>
                <div class="flex items-center gap-2">
                    <div class="w-6 h-6 rounded-t bg-zinc-700 border border-zinc-600 opacity-50"></div>
                    <span class="text-sm text-zinc-400">Booked</span>
                </div>
                <div class="flex items-center gap-2">
                    <div class="w-8 h-6 rounded-t bg-zinc-800 border border-zinc-600 flex items-end justify-center pb-1"><i class="fa-solid fa-heart text-[8px] opacity-50"></i></div>
                    <span class="text-sm text-zinc-400">Sweetbox</span>
                </div>
            </div>
        </div>

        <!-- Sidebar Summary -->
        <div class="w-full lg:w-80 shrink-0">
            <div class="bg-card border border-zinc-800 rounded-2xl p-6 sticky top-24">
                <h3 class="text-lg font-bold text-white mb-4">Booking Summary</h3>
                
                <div class="space-y-4 mb-6">
                    <div class="flex justify-between items-start border-b border-zinc-800 pb-4">
                        <span class="text-zinc-400 text-sm">Selected Seats</span>
                        <div id="selected-seats-display" class="text-white font-bold text-right flex flex-wrap justify-end gap-1 max-w-[150px]">
                            <span class="text-zinc-600 font-normal italic text-sm">None</span>
                        </div>
                    </div>
                    <div class="flex justify-between items-center border-b border-zinc-800 pb-4">
                        <span class="text-zinc-400 text-sm">Total Tickets</span>
                        <span id="total-tickets" class="text-white font-bold">0</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-zinc-400 text-sm">Total Price</span>
                        <span class="text-primary font-bold text-lg">Rp <span id="total-price">0</span></span>
                    </div>
                </div>

                <form action="<?= base_url('customer/booking/checkout') ?>" method="POST" id="checkout-form">
                    <?= csrf_field() ?>
                    <input type="hidden" name="schedule_id" value="<?= $schedule->id ?>">
                    <input type="hidden" name="selected_seats" id="input-selected-seats" value="">
                    
                    <button type="submit" id="btn-checkout" disabled
                            class="w-full bg-primary hover:bg-red-700 disabled:opacity-50 disabled:cursor-not-allowed text-white font-bold py-3 px-4 rounded-xl shadow-[0_5px_15px_rgba(229,9,20,0.3)] transition-all flex items-center justify-center gap-2">
                        Continue to Checkout <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    const ticketPrice = <?= $schedule->price ?>;
    let selectedSeats = [];

    $('.seat-selectable').click(function() {
        const id = $(this).data('id');
        const label = $(this).data('label');

        if ($(this).hasClass('bg-primary')) {
            // Deselect
            $(this).removeClass('bg-primary border-primary text-white').addClass('bg-zinc-800 border-zinc-600 text-zinc-300');
            selectedSeats = selectedSeats.filter(s => s.id !== id);
        } else {
            // Select (Max 8 tickets)
            if (selectedSeats.length >= 8) {
                alert('You can only select up to 8 seats per booking.');
                return;
            }
            $(this).addClass('bg-primary border-primary text-white').removeClass('bg-zinc-800 border-zinc-600 text-zinc-300');
            selectedSeats.push({id: id, label: label});
        }

        updateSummary();
    });

    function updateSummary() {
        const count = selectedSeats.length;
        const total = count * ticketPrice;
        
        $('#total-tickets').text(count);
        $('#total-price').text(total.toLocaleString('id-ID'));
        
        if (count > 0) {
            const labels = selectedSeats.map(s => `<span class="bg-zinc-800 text-xs px-2 py-1 rounded border border-zinc-700">${s.label}</span>`).join('');
            $('#selected-seats-display').html(labels);
            $('#btn-checkout').prop('disabled', false);
            $('#input-selected-seats').val(selectedSeats.map(s => s.id).join(','));
        } else {
            $('#selected-seats-display').html('<span class="text-zinc-600 font-normal italic text-sm">None</span>');
            $('#btn-checkout').prop('disabled', true);
            $('#input-selected-seats').val('');
        }
    }
</script>
<?= $this->endSection() ?>
