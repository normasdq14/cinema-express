<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<?php
$statusColors = [
    'active'    => 'bg-green-500/10 text-green-400 border-green-500/20',
    'completed' => 'bg-blue-500/10 text-blue-400 border-blue-500/20',
    'cancelled' => 'bg-red-500/10 text-red-400 border-red-500/20',
];
?>

<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-white">Schedule Management</h1>
        <nav class="text-sm text-zinc-500 mt-1">
            <i class="fa-solid fa-house mr-1"></i>
            <a href="<?= base_url('admin/dashboard') ?>" class="hover:text-white">Dashboard</a>
            <i class="fa-solid fa-chevron-right text-xs mx-2"></i>
            <span class="text-zinc-300 font-medium">Schedules</span>
        </nav>
    </div>
    <?php if (can('schedules.create')): ?>
    <a href="<?= base_url('admin/schedules/create') ?>"
       class="inline-flex items-center gap-2 bg-primary hover:bg-red-700 text-white text-sm font-medium px-4 py-2 rounded-lg shadow shadow-primary/30 transition-all">
        <i class="fa-solid fa-plus"></i> Add New Schedule
    </a>
    <?php endif; ?>
</div>

<?= $this->include('components/alert') ?>

<!-- Filters -->
<form method="GET" action="" class="flex flex-col sm:flex-row gap-3 mb-6 bg-card border border-zinc-800 p-4 rounded-xl">
    <div class="flex-1">
        <label class="block text-xs font-medium text-zinc-400 mb-1">Movie</label>
        <select name="movie_id" class="w-full bg-zinc-900 border border-zinc-700 text-sm text-zinc-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-1 focus:ring-primary transition-colors">
            <option value="">-- All Movies --</option>
            <?php foreach ($movies as $movie): ?>
                <option value="<?= $movie->id ?>" <?= ($filters['movie_id'] ?? '') == $movie->id ? 'selected' : '' ?>><?= esc($movie->title) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="flex-1">
        <label class="block text-xs font-medium text-zinc-400 mb-1">Cinema</label>
        <select name="cinema_id" class="w-full bg-zinc-900 border border-zinc-700 text-sm text-zinc-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-1 focus:ring-primary transition-colors">
            <option value="">-- All Cinemas --</option>
            <?php foreach ($cinemas as $cinema): ?>
                <option value="<?= $cinema->id ?>" <?= ($filters['cinema_id'] ?? '') == $cinema->id ? 'selected' : '' ?>><?= esc($cinema->name) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="flex-1">
        <label class="block text-xs font-medium text-zinc-400 mb-1">Date</label>
        <input type="date" name="date" value="<?= esc($filters['date'] ?? '') ?>" class="w-full bg-zinc-900 border border-zinc-700 text-sm text-zinc-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-1 focus:ring-primary transition-colors">
    </div>

    <div class="flex items-end gap-2">
        <button type="submit" class="bg-zinc-700 hover:bg-zinc-600 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors h-[38px]">
            <i class="fa-solid fa-filter mr-1"></i> Filter
        </button>
        <a href="<?= base_url('admin/schedules') ?>" class="bg-zinc-900 border border-zinc-700 hover:bg-zinc-800 text-zinc-400 text-sm px-4 py-2 rounded-lg transition-colors text-center h-[38px] flex items-center">Reset</a>
    </div>
</form>

<!-- Table -->
<div class="bg-card border border-zinc-800 rounded-xl overflow-hidden shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-zinc-900/70 border-b border-zinc-800">
                <tr>
                    <th class="text-left px-6 py-4 font-medium text-zinc-400">Date & Time</th>
                    <th class="text-left px-6 py-4 font-medium text-zinc-400">Movie</th>
                    <th class="text-left px-6 py-4 font-medium text-zinc-400">Location</th>
                    <th class="text-left px-6 py-4 font-medium text-zinc-400">Price (Rp)</th>

                    <th class="text-right px-6 py-4 font-medium text-zinc-400">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-800">
                <?php if (empty($schedules)): ?>
                <tr>
                    <td colspan="6" class="text-center py-16 text-zinc-500">
                        <i class="fa-solid fa-calendar-xmark text-4xl mb-3 block opacity-30"></i>
                        No schedules found.
                    </td>
                </tr>
                <?php endif; ?>
                <?php foreach ($schedules as $schedule): ?>
                <tr class="hover:bg-zinc-900/40 transition-colors">
                    <td class="px-6 py-4">
                        <p class="font-medium text-white"><?= date('D, d M Y', strtotime($schedule->show_date)) ?></p>
                        <p class="text-xs text-primary font-bold mt-0.5"><?= date('H:i', strtotime($schedule->start_time)) ?> - <?= date('H:i', strtotime($schedule->end_time)) ?></p>
                    </td>
                    <td class="px-6 py-4 font-medium text-white">
                        <?= esc($schedule->movie_title) ?>
                    </td>
                    <td class="px-6 py-4">
                        <p class="text-zinc-300"><?= esc($schedule->cinema_name) ?></p>
                        <p class="text-xs text-zinc-500"><?= esc($schedule->studio_name) ?></p>
                    </td>
                    <td class="px-6 py-4 text-white font-medium">
                        <?= number_format($schedule->price, 0, ',', '.') ?>
                    </td>

                    <td class="px-6 py-4 text-right">
                        <div class="flex justify-end items-center gap-2">
                            <?php if (can('schedules.edit')): ?>
                            <a href="<?= base_url('admin/schedules/edit/'.$schedule->id) ?>" class="p-1.5 rounded-lg bg-zinc-800 hover:bg-blue-500/20 text-zinc-400 hover:text-blue-400 transition-colors" title="Edit">
                                <i class="fa-solid fa-pen text-xs"></i>
                            </a>
                            <?php endif; ?>
                            <?php if (can('schedules.delete')): ?>
                            <a href="<?= base_url('admin/schedules/delete/'.$schedule->id) ?>" onclick="return confirm('Delete this schedule?')" class="p-1.5 rounded-lg bg-zinc-800 hover:bg-red-500/20 text-zinc-400 hover:text-red-400 transition-colors" title="Delete">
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
