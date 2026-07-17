<?= $this->extend('layouts/owner') ?>
<?= $this->section('content') ?>

<?php
$statusColors = [
    'active'   => 'bg-green-500/10 text-green-400 border-green-500/20',
    'inactive' => 'bg-red-500/10 text-red-400 border-red-500/20',
];
?>

<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-white">Promotion Management</h1>
        <nav class="text-sm text-zinc-600 mt-1">
            <i class="fa-solid fa-house mr-1"></i>
            <a href="<?= base_url('owner/dashboard') ?>" class="hover:text-white">Dashboard</a>
            <i class="fa-solid fa-chevron-right text-xs mx-2"></i>
            <span class="text-zinc-500 font-medium">Promotions</span>
        </nav>
    </div>
    <?php if (can('promotions.create')): ?>
    <a href="<?= base_url('owner/promotions/create') ?>"
       class="inline-flex items-center gap-2 bg-primary hover:bg-red-700 text-white text-sm font-medium px-4 py-2 rounded-lg shadow shadow-primary/30 transition-all">
        <i class="fa-solid fa-plus"></i> Add New Promotion
    </a>
    <?php endif; ?>
</div>
<!-- Filters -->
<form method="GET" action="" class="flex flex-col sm:flex-row gap-3 mb-6 bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 p-4 rounded-xl">
    <div class="flex-1 relative">
        <label class="block text-xs font-medium text-zinc-600 mb-1">Search Title</label>
        <div class="relative">
            <i class="fa-solid fa-search absolute left-3 top-1/2 -translate-y-1/2 text-zinc-600"></i>
            <input type="text" name="search" value="<?= esc($filters['search'] ?? '') ?>"
                   placeholder="Search promotion title..."
                   class="w-full pl-9 pr-4 py-2 bg-card border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary placeholder-zinc-500 transition-colors">
        </div>
    </div>
    <div class="flex-1">
        <label class="block text-xs font-medium text-zinc-600 mb-1">Status</label>
        <select name="status" class="w-full bg-card border border-zinc-700 text-sm text-zinc-500 rounded-lg px-3 py-2 focus:outline-none focus:ring-1 focus:ring-primary transition-colors">
            <option value="">All Statuses</option>
            <option value="active" <?= ($filters['status'] ?? '') === 'active' ? 'selected' : '' ?>>Active</option>
            <option value="inactive" <?= ($filters['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive</option>
        </select>
    </div>
    <div class="flex items-end gap-2">
        <button type="submit" class="bg-card hover:bg-zinc-600 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors h-[38px]">
            <i class="fa-solid fa-filter mr-1"></i> Filter
        </button>
        <a href="<?= base_url('owner/promotions') ?>" class="bg-card border border-zinc-700 hover:bg-card text-zinc-600 text-sm px-4 py-2 rounded-lg transition-colors text-center h-[38px] flex items-center">Reset</a>
    </div>
</form>

<!-- Table -->
<div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-xl overflow-hidden shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-card/70 border-b border-zinc-800">
                <tr>
                    <th class="text-left px-6 py-4 font-medium text-zinc-600 w-24">Banner</th>
                    <th class="text-left px-6 py-4 font-medium text-zinc-600">Promotion Details</th>
                    <th class="text-left px-6 py-4 font-medium text-zinc-600">Validity Period</th>
                    <th class="text-left px-6 py-4 font-medium text-zinc-600">Status</th>
                    <th class="text-right px-6 py-4 font-medium text-zinc-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-800">
                <?php if (empty($promotions)): ?>
                <tr>
                    <td colspan="5" class="text-center py-16 text-zinc-600">
                        <i class="fa-solid fa-image text-4xl mb-3 block opacity-30"></i>
                        No promotions found.
                    </td>
                </tr>
                <?php endif; ?>
                <?php foreach ($promotions as $promo): ?>
                <?php 
                    $now = date('Y-m-d H:i:s');
                    $isExpired = $now > $promo->end_date;
                ?>
                <tr class="hover:bg-card/40 transition-colors <?= $isExpired ? 'opacity-60' : '' ?>">
                    <td class="px-6 py-4">
                        <div class="w-32 h-16 rounded overflow-hidden bg-card border border-zinc-700">
                            <?php if ($promo->image): ?>
                                <img src="<?= base_url('uploads/promotions/'.$promo->image) ?>" alt="<?= esc($promo->title) ?>" class="w-full h-full object-cover">
                            <?php else: ?>
                                <div class="w-full h-full flex items-center justify-center text-zinc-600"><i class="fa-solid fa-image"></i></div>
                            <?php endif; ?>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <p class="font-bold text-white mb-1"><?= esc($promo->title) ?></p>
                        <p class="text-xs text-zinc-600 line-clamp-2 max-w-sm"><?= esc($promo->description) ?></p>
                        <?php if($isExpired): ?>
                            <span class="inline-block mt-2 text-[10px] font-bold uppercase tracking-wider text-red-500 bg-red-500/10 px-2 py-0.5 rounded border border-red-500/20">Expired</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-4">
                        <p class="text-zinc-500"><i class="fa-regular fa-calendar-check text-zinc-600 mr-1.5"></i> <?= date('d M Y, H:i', strtotime($promo->start_date)) ?></p>
                        <p class="text-zinc-500 mt-1.5"><i class="fa-regular fa-calendar-xmark text-zinc-600 mr-1.5"></i> <?= date('d M Y, H:i', strtotime($promo->end_date)) ?></p>
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-xs font-medium px-2.5 py-1 rounded-full <?= $statusColors[$promo->status] ?? 'bg-card text-zinc-600' ?>">
                            <?= ucfirst($promo->status) ?>
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex justify-end items-center gap-2">
                            <?php if (can('promotions.edit')): ?>
                            <a href="<?= base_url('owner/promotions/edit/'.$promo->id) ?>" class="p-1.5 rounded-lg bg-card hover:bg-blue-500/20 text-zinc-600 hover:text-blue-400 transition-colors" title="Edit">
                                <i class="fa-solid fa-pen text-xs"></i>
                            </a>
                            <?php endif; ?>
                            <?php if (can('promotions.delete')): ?>
                            <a href="<?= base_url('owner/promotions/delete/'.$promo->id) ?>" onclick="return confirm('Delete this promotion?')" class="p-1.5 rounded-lg bg-card hover:bg-red-500/20 text-zinc-600 hover:text-red-400 transition-colors" title="Delete">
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
