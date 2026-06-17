<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<?php
$statusColors = [
    'active'      => 'bg-green-500/10 text-green-400 border-green-500/20',
    'maintenance' => 'bg-yellow-500/10 text-yellow-400 border-yellow-500/20',
];
$typeLabels = [
    'standard' => 'Standard',
    'imax'     => 'IMAX',
    'premiere' => 'Premiere',
    '4dx'      => '4DX',
];
?>

<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-white">Studio Management</h1>
        <nav class="text-sm text-zinc-500 mt-1">
            <i class="fa-solid fa-house mr-1"></i>
            <a href="<?= base_url('admin/dashboard') ?>" class="hover:text-white">Dashboard</a>
            <i class="fa-solid fa-chevron-right text-xs mx-2"></i>
            <span class="text-zinc-300 font-medium">Studios</span>
        </nav>
    </div>
    <?php if (can('studios.create')): ?>
    <a href="<?= base_url('admin/studios/create') ?>"
       class="inline-flex items-center gap-2 bg-primary hover:bg-red-700 text-white text-sm font-medium px-4 py-2 rounded-lg shadow shadow-primary/30 transition-all">
        <i class="fa-solid fa-plus"></i> Add New Studio
    </a>
    <?php endif; ?>
</div>

<?= $this->include('components/alert') ?>

<!-- Filters -->
<form method="GET" action="" class="flex flex-col sm:flex-row gap-3 mb-6">
    <div class="flex-1 relative">
        <i class="fa-solid fa-search absolute left-3 top-1/2 -translate-y-1/2 text-zinc-500"></i>
        <input type="text" name="search" value="<?= esc($filters['search'] ?? '') ?>"
               placeholder="Search studio name..."
               class="w-full pl-9 pr-4 py-2 bg-zinc-900 border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary placeholder-zinc-500 transition-colors">
    </div>
    <select name="cinema_id" class="bg-zinc-900 border border-zinc-700 text-sm text-zinc-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-1 focus:ring-primary transition-colors">
        <option value="">All Cinemas</option>
        <?php foreach ($cinemas as $cinema): ?>
            <option value="<?= $cinema->id ?>" <?= ($filters['cinema_id'] ?? '') == $cinema->id ? 'selected' : '' ?>><?= esc($cinema->name) ?></option>
        <?php endforeach; ?>
    </select>
    <select name="type" class="bg-zinc-900 border border-zinc-700 text-sm text-zinc-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-1 focus:ring-primary transition-colors">
        <option value="">All Types</option>
        <?php foreach ($typeLabels as $val => $label): ?>
            <option value="<?= $val ?>" <?= ($filters['type'] ?? '') === $val ? 'selected' : '' ?>><?= $label ?></option>
        <?php endforeach; ?>
    </select>
    <button type="submit" class="bg-zinc-700 hover:bg-zinc-600 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors">
        <i class="fa-solid fa-filter mr-1"></i> Filter
    </button>
    <a href="<?= base_url('admin/studios') ?>" class="bg-zinc-900 border border-zinc-700 hover:bg-zinc-800 text-zinc-400 text-sm px-4 py-2 rounded-lg transition-colors text-center">Reset</a>
</form>

<div class="bg-card border border-zinc-800 rounded-xl overflow-hidden shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-zinc-900/70 border-b border-zinc-800">
                <tr>
                    <th class="text-left px-6 py-4 font-medium text-zinc-400">#</th>
                    <th class="text-left px-6 py-4 font-medium text-zinc-400">Cinema</th>
                    <th class="text-left px-6 py-4 font-medium text-zinc-400">Studio Name</th>
                    <th class="text-left px-6 py-4 font-medium text-zinc-400">Type</th>
                    <th class="text-left px-6 py-4 font-medium text-zinc-400">Capacity</th>

                    <th class="text-right px-6 py-4 font-medium text-zinc-400">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-800">
                <?php if (empty($studios)): ?>
                <tr>
                    <td colspan="7" class="text-center py-16 text-zinc-500">
                        <i class="fa-solid fa-person-booth text-4xl mb-3 block opacity-30"></i>
                        No studios found.
                    </td>
                </tr>
                <?php endif; ?>
                <?php foreach ($studios as $i => $studio): ?>
                <tr class="hover:bg-zinc-900/40 transition-colors">
                    <td class="px-6 py-4 text-zinc-500"><?= $i + 1 ?></td>
                    <td class="px-6 py-4 font-medium text-white"><?= esc($studio->cinema_name ?? 'Unknown') ?></td>
                    <td class="px-6 py-4 text-white"><?= esc($studio->name) ?></td>
                    <td class="px-6 py-4">
                        <span class="text-xs font-medium px-2 py-1 rounded bg-blue-500/10 text-blue-400 border border-blue-500/20">
                            <?= $typeLabels[$studio->type] ?? ucfirst($studio->type) ?>
                        </span>
                    </td>
                    <td class="px-6 py-4 text-zinc-300"><?= $studio->capacity ?> seats</td>

                    <td class="px-6 py-4 text-right">
                        <div class="flex justify-end items-center gap-2">
                            <?php if (can('studios.edit')): ?>
                            <a href="<?= base_url('admin/studios/edit/'.$studio->id) ?>" class="p-1.5 rounded-lg bg-zinc-800 hover:bg-blue-500/20 text-zinc-400 hover:text-blue-400 transition-colors" title="Edit">
                                <i class="fa-solid fa-pen text-xs"></i>
                            </a>
                            <?php endif; ?>
                            <?php if (can('studios.delete')): ?>
                            <a href="<?= base_url('admin/studios/delete/'.$studio->id) ?>" onclick="return confirm('Delete this studio?')" class="p-1.5 rounded-lg bg-zinc-800 hover:bg-red-500/20 text-zinc-400 hover:text-red-400 transition-colors" title="Delete">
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
