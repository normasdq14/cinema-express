<?= $this->extend('layouts/customer') ?>
<?= $this->section('content') ?>

<div class="max-w-6xl mx-auto px-4 py-8">
    <div class="flex items-center gap-3 mb-8">
        <a href="<?= base_url('movie/' . $schedule->movie_id) ?>" class="w-10 h-10 rounded-full bg-card flex items-center justify-center text-white hover:bg-zinc-700 transition-colors">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-white"><?= esc($schedule->movie->title) ?></h1>
            <p class="text-zinc-500 text-sm">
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
            
            <!-- Screen -->
            <div class="w-full mb-10">
                <div class="flex items-center gap-3 mb-2 max-w-3xl mx-auto">
                    <div class="flex-1 h-[3px] bg-gradient-to-r from-transparent to-zinc-400 rounded-full"></div>
                    <span class="text-white font-bold text-xl tracking-widest px-3">Screen</span>
                    <div class="flex-1 h-[3px] bg-gradient-to-l from-transparent to-zinc-400 rounded-full"></div>
                </div>
                <div class="h-[6px] bg-gradient-to-b from-zinc-400/80 to-transparent rounded-full max-w-3xl mx-auto shadow-[0_4px_15px_rgba(200,200,200,0.3)]"></div>
            </div>

            <?php
            // Collect all unique column numbers across all rows
            $allColNums = [];
            foreach ($seatMap as $row => $seats) {
                foreach ($seats as $seat) {
                    $allColNums[] = (int)$seat->seat_number;
                }
            }
            $allColNums = array_unique($allColNums);
            sort($allColNums);

            // Create groups to force aisles (walkways) at specific columns
            // Group 1: Columns 1-2
            // Group 2: Columns 3-15
            // Group 3: Columns 16+
            $colGroups = [];
            $leftGroup = [];
            $centerGroup = [];
            $rightGroup = [];
            
            foreach ($allColNums as $colNum) {
                if ($colNum <= 2) {
                    $leftGroup[] = $colNum;
                } elseif ($colNum <= 15) {
                    $centerGroup[] = $colNum;
                } else {
                    $rightGroup[] = $colNum;
                }
            }
            
            if (!empty($leftGroup)) $colGroups[] = $leftGroup;
            if (!empty($centerGroup)) $colGroups[] = $centerGroup;
            if (!empty($rightGroup)) $colGroups[] = $rightGroup;

            // Helper: build an index of seats keyed by seat_number for a given row's seats
            function buildColIndex(array $seats): array {
                $idx = [];
                foreach ($seats as $seat) {
                    $idx[(int)$seat->seat_number] = $seat;
                }
                return $idx;
            }
            ?>

            <div class="w-full flex justify-center overflow-x-auto">
                <div class="w-max mx-auto">

                    <!-- Column header row -->
                    <div class="flex items-center mb-2">
                        <!-- Row label spacer -->
                        <div class="w-8"></div>
                        <?php foreach ($colGroups as $gIndex => $group): ?>
                            <?php if ($gIndex > 0): ?>
                                <!-- Aisle spacer -->
                                <div class="w-4"></div>
                            <?php endif; ?>
                            <?php foreach ($group as $col): ?>
                                <div class="w-9 text-center text-xs text-zinc-500 font-semibold"><?= $col ?></div>
                            <?php endforeach; ?>
                        <?php endforeach; ?>
                        <!-- Row label spacer -->
                        <div class="w-8"></div>
                    </div>

                    <!-- Seat rows -->
                    <?php foreach ($seatMap as $rowLabel => $rowSeats):
                        $colIndex = buildColIndex($rowSeats);
                    ?>
                    <div class="flex items-center mb-1.5">
                        <!-- Row label left -->
                        <div class="w-8 text-center text-xs font-bold text-zinc-500"><?= esc($rowLabel) ?></div>

                        <?php foreach ($colGroups as $gIndex => $group): ?>
                            <?php if ($gIndex > 0): ?>
                                <!-- Aisle spacer -->
                                <div class="w-4"></div>
                            <?php endif; ?>
                            <?php foreach ($group as $col):
                                $seat = $colIndex[$col] ?? null;
                            ?>
                                <?php if ($seat): ?>
                                    <?php
                                    $isBooked = $seat->is_booked;
                                    $isMaint  = $seat->status === 'maintenance';
                                    $disabled = $isBooked || $isMaint;
                                    if ($isMaint) {
                                        $cls = 'w-8 h-8 rounded flex items-center justify-center text-[10px] font-bold border bg-card border-zinc-700 text-zinc-700 cursor-not-allowed';
                                    } elseif ($isBooked) {
                                        $cls = 'w-8 h-8 rounded flex items-center justify-center text-[10px] font-bold border bg-primary/80 border-primary text-white cursor-not-allowed';
                                    } else {
                                        $cls = 'w-8 h-8 rounded flex items-center justify-center text-[10px] font-bold border bg-zinc-800 border-zinc-600 text-zinc-300 cursor-pointer hover:border-primary seat-selectable transition-all';
                                    }
                                    ?>
                                    <div class="w-9 flex justify-center">
                                        <div class="<?= $cls ?>"
                                             <?= !$disabled ? "data-id=\"{$seat->id}\" data-label=\"" . esc($rowLabel . $seat->seat_number) . "\"" : '' ?>
                                             title="<?= esc($rowLabel . $seat->seat_number) ?>">
                                            <?= $isBooked ? '✕' : esc($seat->seat_number) ?>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <div class="w-9"></div>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        <?php endforeach; ?>

                        <!-- Row label right -->
                        <div class="w-8 text-center text-xs font-bold text-zinc-500"><?= esc($rowLabel) ?></div>
                    </div>
                    <?php endforeach; ?>

                </div>
            </div>

            <!-- Legend -->
            <div class="flex flex-wrap justify-center gap-6 mt-10 pt-6 border-t border-zinc-800">
                <div class="flex items-center gap-2">
                    <div class="w-7 h-7 rounded bg-zinc-800 border border-zinc-600 flex items-center justify-center text-[10px] text-zinc-300 font-bold"></div>
                    <span class="text-sm text-zinc-500">Tersedia</span>
                </div>
                <div class="flex items-center gap-2">
                    <div class="w-7 h-7 rounded bg-primary border border-primary flex items-center justify-center text-[10px] text-white font-bold"></div>
                    <span class="text-sm text-zinc-500">Dipilih</span>
                </div>
                <div class="flex items-center gap-2">
                    <div class="w-7 h-7 rounded bg-primary/80 border border-primary flex items-center justify-center text-white font-bold text-sm">✕</div>
                    <span class="text-sm text-zinc-500">Dipesan</span>
                </div>
            </div>
        </div>

        <!-- Sidebar Summary -->
        <div class="w-full lg:w-80 shrink-0">
            <div class="bg-card border border-zinc-800 rounded-2xl p-6 sticky top-24">
                <h3 class="text-lg font-bold text-white mb-4">Ringkasan Pesanan</h3>
                
                <div class="space-y-4 mb-6">
                    <div class="flex justify-between items-start border-b border-zinc-800 pb-4">
                        <span class="text-zinc-500 text-sm">Kursi Dipilih</span>
                        <div id="selected-seats-display" class="text-white font-bold text-right flex flex-wrap justify-end gap-1 max-w-[150px]">
                            <span class="text-zinc-600 font-normal italic text-sm">Belum ada</span>
                        </div>
                    </div>
                    <div class="flex justify-between items-center border-b border-zinc-800 pb-4">
                        <span class="text-zinc-500 text-sm">Total Tiket</span>
                        <span id="total-tickets" class="text-white font-bold">0</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-zinc-500 text-sm">Total Harga</span>
                        <span class="text-primary font-bold text-lg">Rp <span id="total-price">0</span></span>
                    </div>
                </div>

                <form action="<?= base_url('customer/booking/checkout-process') ?>" method="POST" id="checkout-form">
                    <?= csrf_field() ?>
                    <input type="hidden" name="schedule_id" value="<?= $schedule->id ?>">
                    <input type="hidden" name="selected_seats" id="input-selected-seats" value="">
                    
                    <button type="submit" id="btn-checkout" disabled
                            class="w-full bg-primary hover:bg-red-700 disabled:opacity-50 disabled:cursor-not-allowed text-white font-bold py-3 px-4 rounded-xl shadow-[0_5px_15px_rgba(229,9,20,0.3)] transition-all flex items-center justify-center gap-2">
                        Lanjut ke Pembayaran <i class="fa-solid fa-arrow-right"></i>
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
            $(this).removeClass('bg-primary border-primary text-white').addClass('bg-card border-zinc-600 text-zinc-400');
            selectedSeats = selectedSeats.filter(s => s.id !== id);
        } else {
            // Select (Max 8 tickets)
            if (selectedSeats.length >= 8) {
                alert('Maksimal pemilihan adalah 8 kursi per pesanan.');
                return;
            }
            $(this).addClass('bg-primary border-primary text-white').removeClass('bg-card border-zinc-600 text-zinc-400');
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
            const labels = selectedSeats.map(s => `<span class="bg-card text-xs px-2 py-1 rounded border border-zinc-700">${s.label}</span>`).join('');
            $('#selected-seats-display').html(labels);
            $('#btn-checkout').prop('disabled', false);
            $('#input-selected-seats').val(selectedSeats.map(s => s.id).join(','));
        } else {
            $('#selected-seats-display').html('<span class="text-zinc-600 font-normal italic text-sm">Belum ada</span>');
            $('#btn-checkout').prop('disabled', true);
            $('#input-selected-seats').val('');
        }
    }
</script>
<?= $this->endSection() ?>
