<!-- Seat Map Partial (loaded via AJAX into POS modal) -->
<div class="w-full max-w-2xl mx-auto text-center mb-10">
    <div class="h-2 w-3/4 bg-primary/80 mx-auto rounded-t-full shadow-[0_15px_30px_rgba(229,9,20,0.3)]"></div>
    <div class="text-xs font-bold tracking-[0.5em] text-zinc-600 mt-3">SCREEN</div>
</div>

<div class="flex flex-col items-center gap-2.5 overflow-x-auto pb-4">
    <?php foreach ($seatMap as $row => $seats): ?>
        <div class="flex items-center gap-3 justify-center w-max min-w-full">
            <div class="w-6 text-zinc-600 font-bold text-sm text-right"><?= esc($row) ?></div>
            <div class="flex gap-1.5">
                <?php foreach ($seats as $seat): ?>
                    <?php 
                        $isBooked = $seat->is_booked;
                        $isMaintenance = $seat->status === 'maintenance';
                        $disabled = $isBooked || $isMaintenance;
                        
                        $baseClass = 'relative h-9 border rounded-t-lg rounded-b flex items-center justify-center text-xs font-bold transition-all select-none ';
                        
                        if ($seat->type === 'sweetbox') $baseClass .= ' w-16';
                        else $baseClass .= ' w-9';

                        if ($isMaintenance) {
                            $seatClass = $baseClass . ' bg-card border-zinc-700 text-zinc-700 cursor-not-allowed';
                        } elseif ($isBooked) {
                            $seatClass = $baseClass . ' bg-zinc-700 border-zinc-600 text-zinc-600 cursor-not-allowed opacity-40';
                        } else {
                            $seatClass = $baseClass . ' bg-card border-zinc-600 text-zinc-400 cursor-pointer hover:border-primary pos-seat-selectable';
                        }
                    ?>
                    <div class="<?= $seatClass ?>" 
                         data-id="<?= $seat->id ?>" 
                         data-label="<?= esc($row . $seat->seat_number) ?>">
                        <?= esc($seat->seat_number) ?>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="w-6 text-zinc-600 font-bold text-sm text-left"><?= esc($row) ?></div>
        </div>
    <?php endforeach; ?>
</div>

<!-- Legend -->
<div class="flex flex-wrap justify-center gap-5 mt-8 pt-4 border-t border-zinc-800">
    <div class="flex items-center gap-2">
        <div class="w-5 h-5 rounded-t bg-card border border-zinc-600"></div>
        <span class="text-xs text-zinc-500">Available</span>
    </div>
    <div class="flex items-center gap-2">
        <div class="w-5 h-5 rounded-t bg-primary border border-primary"></div>
        <span class="text-xs text-zinc-500">Selected</span>
    </div>
    <div class="flex items-center gap-2">
        <div class="w-5 h-5 rounded-t bg-zinc-700 border border-zinc-600 opacity-40"></div>
        <span class="text-xs text-zinc-500">Booked</span>
    </div>
</div>
