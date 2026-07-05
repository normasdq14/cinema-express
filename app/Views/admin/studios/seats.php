<?= $this->extend('layouts/admin') ?>

<?= $this->section('title') ?>
<?= esc($title) ?>
<?= $this->endSection() ?>

<?= $this->section('header_actions') ?>
<a href="<?= base_url('admin/studios') ?>" class="inline-flex items-center gap-2 bg-card hover:bg-card text-white font-medium px-4 py-2 rounded-xl transition-all">
    <i class="fa-solid fa-arrow-left"></i>
    Back to Studios
</a>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-xl overflow-hidden shadow-sm p-6">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
        <div>
            <h2 class="text-xl font-bold text-white mb-1">Seat Layout</h2>
            <p class="text-sm text-zinc-600">Click a seat to toggle its maintenance status.</p>
        </div>
        <div class="flex items-center gap-6 text-sm">
            <div class="flex items-center gap-2 text-zinc-500">
                <div class="w-6 h-6 rounded bg-card/50 border border-zinc-700 flex items-center justify-center"></div>
                Available
            </div>
            <div class="flex items-center gap-2 text-zinc-500">
                <div class="w-6 h-6 rounded bg-red-500/20 text-red-500 border border-red-500/50 flex items-center justify-center"><i class="fa-solid fa-wrench text-[10px]"></i></div>
                Maintenance
            </div>
        </div>
    </div>

    <!-- Screen area -->
    <div class="w-full max-w-4xl mx-auto mb-16 relative">
        <div class="h-2 w-full bg-gradient-to-b from-blue-500/50 to-transparent rounded-t-full opacity-50 shadow-[0_0_20px_rgba(59,130,246,0.3)]"></div>
        <div class="h-8 w-full flex items-center justify-center -mt-2">
            <span class="text-xs tracking-[0.5em] text-zinc-600 font-semibold uppercase">Screen</span>
        </div>
    </div>

    <!-- Seat Map -->
    <div class="overflow-x-auto pb-8">
        <div class="flex flex-col items-center gap-4 min-w-max mx-auto">
            <?php if (empty($groupedSeats)): ?>
                <div class="text-center py-10 text-zinc-600">
                    <p>No seats found for this studio.</p>
                </div>
            <?php else: ?>
                <?php foreach ($groupedSeats as $rowName => $rowSeats): ?>
                    <div class="flex items-center gap-6">
                        <!-- Left Row Label -->
                        <div class="w-8 text-center font-bold text-zinc-600"><?= esc($rowName) ?></div>
                        
                        <!-- Seats -->
                        <div class="flex items-center gap-2">
                            <?php foreach ($rowSeats as $seat): ?>
                                <?php 
                                    $isMaintenance = ($seat->status === 'maintenance');
                                    $baseClasses = "w-8 h-8 rounded-t-lg rounded-b-sm flex items-center justify-center text-xs font-medium cursor-pointer transition-all hover:-translate-y-1";
                                    $activeClasses = "bg-card/50 border border-zinc-700 text-zinc-500 hover:bg-zinc-600 hover:border-zinc-500 shadow-md";
                                    $maintenanceClasses = "bg-red-500/20 text-red-500 border border-red-500/50 hover:bg-red-500/30";
                                ?>
                                <button 
                                    type="button" 
                                    class="seat-btn <?= $baseClasses ?> <?= $isMaintenance ? $maintenanceClasses : $activeClasses ?>"
                                    data-id="<?= $seat->id ?>"
                                    data-status="<?= $seat->status ?>"
                                    title="<?= esc($rowName . $seat->seat_number) ?> - <?= ucfirst($seat->type) ?>"
                                >
                                    <?php if ($isMaintenance): ?>
                                        <i class="fa-solid fa-wrench text-[10px]"></i>
                                    <?php else: ?>
                                        <?= esc($seat->seat_number) ?>
                                    <?php endif; ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                        
                        <!-- Right Row Label -->
                        <div class="w-8 text-center font-bold text-zinc-600"><?= esc($rowName) ?></div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(document).ready(function() {
    const csrfName = '<?= csrf_token() ?>';
    
    $('.seat-btn').on('click', function() {
        const btn = $(this);
        const seatId = btn.data('id');
        const currentStatus = btn.data('status');
        const csrfHash = $('meta[name="csrf-token"]').attr('content');
        
        // Add loading state
        const originalContent = btn.html();
        btn.html('<i class="fa-solid fa-circle-notch fa-spin text-[10px]"></i>');
        btn.prop('disabled', true);
        
        $.ajax({
            url: '<?= base_url("admin/studios/seats/{$studio->id}/toggle") ?>',
            type: 'POST',
            data: {
                [csrfName]: csrfHash,
                seat_id: seatId
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    const newStatus = response.new_status;
                    btn.data('status', newStatus);
                    
                    btn.removeClass('bg-card/50 border border-zinc-700 text-zinc-500 hover:bg-zinc-600 hover:border-zinc-500 shadow-md bg-red-500/20 text-red-500 border border-red-500/50 hover:bg-red-500/30');
                    
                    if (newStatus === 'maintenance') {
                        btn.addClass('bg-red-500/20 text-red-500 border border-red-500/50 hover:bg-red-500/30');
                        btn.html('<i class="fa-solid fa-wrench text-[10px]"></i>');
                    } else {
                        btn.addClass('bg-card/50 border border-zinc-700 text-zinc-500 hover:bg-zinc-600 hover:border-zinc-500 shadow-md');
                        const title = btn.attr('title').split(' ')[0];
                        const number = title.replace(/[^0-9]/g, '');
                        btn.html(number);
                    }
                } else {
                    alert(response.message || 'Failed to update seat status.');
                    btn.html(originalContent);
                }
            },
            error: function() {
                alert('An error occurred while communicating with the server.');
                btn.html(originalContent);
            },
            complete: function() {
                btn.prop('disabled', false);
            }
        });
    });
});
</script>
<?= $this->endSection() ?>
