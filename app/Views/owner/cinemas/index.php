<?= $this->extend('layouts/owner') ?>
<?= $this->section('content') ?>

<?php
$statusColors = [
    'active'   => 'bg-green-500/10 text-green-400 border-green-500/20',
    'inactive' => 'bg-red-500/10 text-red-400 border-red-500/20',
];
?>

<?php $this->section('header_actions') ?>
    <?php if (can('cinemas.create')): ?>
    <a href="<?= base_url('owner/cinemas/create') ?>"
       class="inline-flex items-center gap-2 bg-primary hover:bg-red-700 text-white text-sm font-medium px-4 py-2 rounded-lg shadow shadow-primary/30 transition-all">
        <i class="fa-solid fa-plus"></i> Add New Cinema
    </a>
    <?php endif; ?>
<?php $this->endSection() ?>

<!-- Filters -->
<form method="GET" action="" class="flex flex-col sm:flex-row gap-3 mb-6">
    <div class="flex-1 relative">
        <i class="fa-solid fa-search absolute left-3 top-1/2 -translate-y-1/2 text-zinc-600"></i>
        <input type="text" name="search" value="<?= esc($filters['search'] ?? '') ?>"
               placeholder="Search by name or city..."
               class="w-full pl-9 pr-4 py-2 bg-card border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary placeholder-zinc-500 transition-colors">
    </div>

    <button type="submit" class="bg-card hover:bg-zinc-600 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors">
        <i class="fa-solid fa-filter mr-1"></i> Filter
    </button>
    <a href="<?= base_url('owner/cinemas') ?>" class="bg-card border border-zinc-700 hover:bg-card text-zinc-600 text-sm px-4 py-2 rounded-lg transition-colors text-center">Reset</a>
</form>

<div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-xl overflow-hidden shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-card/70 border-b border-zinc-800">
                <tr>
                    <th class="text-left px-6 py-4 font-medium text-zinc-600">#</th>
                    <th class="text-left px-6 py-4 font-medium text-zinc-600">Cinema Name</th>
                    <th class="text-left px-6 py-4 font-medium text-zinc-600">City</th>

                    <th class="text-right px-6 py-4 font-medium text-zinc-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-800">
                <?php if (empty($cinemas)): ?>
                <tr>
                    <td colspan="6" class="text-center py-16 text-zinc-600">
                        <i class="fa-solid fa-building text-4xl mb-3 block opacity-30"></i>
                        No cinemas found.
                    </td>
                </tr>
                <?php endif; ?>
                <?php foreach ($cinemas as $i => $cinema): ?>
                <tr class="hover:bg-card/40 transition-colors">
                    <td class="px-6 py-4 text-zinc-600"><?= $i + 1 ?></td>
                    <td class="px-6 py-4 font-medium text-white"><?= esc($cinema->name) ?></td>
                    <td class="px-6 py-4 text-zinc-500"><?= esc($cinema->city) ?></td>

                    <td class="px-6 py-4 text-right">
                        <div class="flex justify-end items-center gap-2">
                            <a href="<?= base_url('owner/cinemas/show/'.$cinema->id) ?>" class="p-1.5 rounded-lg bg-card hover:bg-card text-zinc-600 hover:text-white transition-colors" title="View">
                                <i class="fa-solid fa-eye text-xs"></i>
                            </a>
                            <?php if (can('cinemas.edit')): ?>
                            <a href="<?= base_url('owner/cinemas/edit/'.$cinema->id) ?>" class="p-1.5 rounded-lg bg-card hover:bg-blue-500/20 text-zinc-600 hover:text-blue-400 transition-colors" title="Edit">
                                <i class="fa-solid fa-pen text-xs"></i>
                            </a>
                            <?php endif; ?>
                            <?php if (can('cinemas.delete')): ?>
                            <a href="<?= base_url('owner/cinemas/delete/'.$cinema->id) ?>" onclick="return confirm('Delete this cinema?')" class="p-1.5 rounded-lg bg-card hover:bg-red-500/20 text-zinc-600 hover:text-red-400 transition-colors" title="Delete">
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
