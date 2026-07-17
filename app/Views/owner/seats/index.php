<?= $this->extend('layouts/owner') ?>
<?= $this->section('content') ?>

<?php
$statusColors = [
    'active'      => 'bg-green-500/10 text-green-400 border-green-500/20',
    'maintenance' => 'bg-yellow-500/10 text-yellow-400 border-yellow-500/20',
];
$typeLabels = [
    'regular'    => 'Regular',
    'sweetbox'   => 'Sweetbox',
    'wheelchair' => 'Wheelchair',
];
?>

<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-white">Seat Management</h1>
        <nav class="text-sm text-zinc-600 mt-1">
            <i class="fa-solid fa-house mr-1"></i>
            <a href="<?= base_url('owner/dashboard') ?>" class="hover:text-white">Dashboard</a>
            <i class="fa-solid fa-chevron-right text-xs mx-2"></i>
            <span class="text-zinc-500 font-medium">Seats</span>
        </nav>
    </div>
    <?php if (can('seats.create')): ?>
    <a href="<?= base_url('owner/seats/generate') ?>"
       class="inline-flex items-center gap-2 bg-primary hover:bg-red-700 text-white text-sm font-medium px-4 py-2 rounded-lg shadow shadow-primary/30 transition-all">
        <i class="fa-solid fa-wand-magic-sparkles"></i> Generate Seats
    </a>
    <?php endif; ?>
</div>
<!-- Filters -->
<form method="GET" action="" class="flex flex-col sm:flex-row gap-3 mb-6 bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 p-4 rounded-xl">
    <div class="flex-1">
        <label class="block text-xs font-medium text-zinc-600 mb-1">Cinema</label>
        <select name="cinema_id" id="filter_cinema_id" class="w-full bg-card border border-zinc-700 text-sm text-zinc-500 rounded-lg px-3 py-2 focus:outline-none focus:ring-1 focus:ring-primary transition-colors" onchange="this.form.submit()">
            <option value="">-- All Cinemas --</option>
            <?php foreach ($cinemas as $cinema): ?>
                <option value="<?= $cinema->id ?>" <?= ($filters['cinema_id'] ?? '') == $cinema->id ? 'selected' : '' ?>><?= esc($cinema->name) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="flex-1">
        <label class="block text-xs font-medium text-zinc-600 mb-1">Studio</label>
        <select name="studio_id" id="filter_studio_id" class="w-full bg-card border border-zinc-700 text-sm text-zinc-500 rounded-lg px-3 py-2 focus:outline-none focus:ring-1 focus:ring-primary transition-colors" <?= empty($filters['cinema_id']) ? 'disabled' : '' ?>>
            <option value="">-- All Studios --</option>
            <?php foreach ($studios as $studio): ?>
                <option value="<?= $studio->id ?>" <?= ($filters['studio_id'] ?? '') == $studio->id ? 'selected' : '' ?>><?= esc($studio->name) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="flex items-end gap-2">
        <button type="submit" class="bg-card hover:bg-zinc-600 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors h-[38px]">
            <i class="fa-solid fa-filter mr-1"></i> Filter
        </button>
        <a href="<?= base_url('owner/seats') ?>" class="bg-card border border-zinc-700 hover:bg-card text-zinc-600 text-sm px-4 py-2 rounded-lg transition-colors text-center h-[38px] flex items-center">Reset</a>
    </div>
</form>

<?php if (!empty($filters['studio_id']) && !empty($seats)): ?>
<!-- Visual Map Summary (Only shown if filtering by specific studio) -->
<div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-xl p-6 mb-6 overflow-x-auto text-center">
    <h2 class="text-white font-semibold mb-6">Visual Seat Layout Preview</h2>
    <div class="inline-block bg-card w-3/4 max-w-lg mx-auto py-2 rounded-t-3xl mb-8 text-zinc-600 text-xs tracking-widest shadow-[0_10px_20px_rgba(229,9,20,0.1)] border-t border-primary/30">
        SCREEN
    </div>
    
    <div class="flex flex-col items-center gap-2">
        <?php 
        $rowsMap = [];
        foreach ($seats as $seat) {
            $rowsMap[$seat->seat_row][] = $seat;
        }
        ?>
        <?php foreach ($rowsMap as $row => $rowSeats): ?>
            <div class="flex items-center gap-4 justify-center">
                <div class="w-6 text-zinc-600 font-bold text-sm text-right"><?= esc($row) ?></div>
                <div class="flex gap-2">
                    <?php foreach ($rowSeats as $seat): ?>
                        <?php 
                        $seatClass = $seat->status === 'maintenance' ? 'bg-yellow-500/20 border-yellow-500/50 text-yellow-500' : 'bg-card border-zinc-700 text-zinc-500 hover:bg-primary hover:border-primary hover:text-white';
                        if ($seat->type === 'sweetbox') $seatClass .= ' w-16'; // Wider for sweetbox
                        else $seatClass .= ' w-8';
                        ?>
                        <div class="h-8 <?= $seatClass ?> border rounded-t-lg rounded-b-sm flex items-center justify-center text-xs font-medium cursor-default transition-colors" title="<?= esc($row.$seat->seat_number) ?> (<?= $typeLabels[$seat->type] ?>)">
                            <?= esc($seat->seat_number) ?>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="w-6 text-zinc-600 font-bold text-sm text-left"><?= esc($row) ?></div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<!-- List Table -->
<div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-xl overflow-hidden shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-card/70 border-b border-zinc-800">
                <tr>
                    <th class="text-left px-6 py-4 font-medium text-zinc-600">Cinema & Studio</th>
                    <th class="text-left px-6 py-4 font-medium text-zinc-600">Seat ID</th>
                    <th class="text-left px-6 py-4 font-medium text-zinc-600">Type</th>
                    <th class="text-left px-6 py-4 font-medium text-zinc-600">Status</th>
                    <th class="text-right px-6 py-4 font-medium text-zinc-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-800">
                <?php if (empty($seats)): ?>
                <tr>
                    <td colspan="5" class="text-center py-16 text-zinc-600">
                        <i class="fa-solid fa-chair text-4xl mb-3 block opacity-30"></i>
                        No seats found. Try adjusting filters or generate seats.
                    </td>
                </tr>
                <?php endif; ?>
                <?php foreach ($seats as $seat): ?>
                <tr class="hover:bg-card/40 transition-colors">
                    <td class="px-6 py-4">
                        <p class="font-medium text-white"><?= esc($seat->studio_name) ?></p>
                        <p class="text-xs text-zinc-600"><?= esc($seat->cinema_name) ?></p>
                    </td>
                    <td class="px-6 py-4">
                        <span class="inline-block bg-card text-white font-bold px-2.5 py-1 rounded border border-zinc-700">
                            <?= esc($seat->seat_row . $seat->seat_number) ?>
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-xs font-medium px-2 py-1 rounded bg-blue-500/10 text-blue-400 border border-blue-500/20">
                            <?= $typeLabels[$seat->type] ?? ucfirst($seat->type) ?>
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-xs font-medium px-2.5 py-1 rounded-full <?= $statusColors[$seat->status] ?? 'bg-card text-zinc-600' ?>">
                            <?= ucfirst($seat->status) ?>
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex justify-end items-center gap-2">
                            <?php if (can('seats.edit')): ?>
                                <?php if ($seat->status === 'active'): ?>
                                <a href="<?= base_url('owner/seats/toggle/'.$seat->id.'?status=maintenance') ?>" class="p-1.5 rounded-lg bg-card hover:bg-yellow-500/20 text-zinc-600 hover:text-yellow-400 transition-colors" title="Set to Maintenance">
                                    <i class="fa-solid fa-wrench text-xs"></i>
                                </a>
                                <?php else: ?>
                                <a href="<?= base_url('owner/seats/toggle/'.$seat->id.'?status=active') ?>" class="p-1.5 rounded-lg bg-card hover:bg-green-500/20 text-zinc-600 hover:text-green-400 transition-colors" title="Set to Active">
                                    <i class="fa-solid fa-check text-xs"></i>
                                </a>
                                <?php endif; ?>
                            <?php endif; ?>
                            <?php if (can('seats.delete')): ?>
                            <a href="<?= base_url('owner/seats/delete/'.$seat->id) ?>" onclick="return confirm('Delete this individual seat?')" class="p-1.5 rounded-lg bg-card hover:bg-red-500/20 text-zinc-600 hover:text-red-400 transition-colors" title="Delete">
                                <i class="fa-solid fa-trash text-xs"></i>
                            </a>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if (isset($pager)): ?>
    <div class="mt-4">
        <?= $pager->links('default', 'pagination') ?>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    $('#filter_cinema_id').change(function() {
        const cinemaId = $(this).val();
        const studioSelect = $('#filter_studio_id');
        
        studioSelect.empty().append('<option value="">-- All Studios --</option>');
        
        if (cinemaId) {
            studioSelect.prop('disabled', false);
            // Fetch studios
            $.get('<?= base_url('owner/seats/api-studios/') ?>' + cinemaId, function(data) {
                data.forEach(function(studio) {
                    studioSelect.append(new Option(studio.name, studio.id));
                });
            });
        } else {
            studioSelect.prop('disabled', true);
        }
    });
</script>
<?= $this->endSection() ?>
