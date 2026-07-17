<?= $this->extend('layouts/owner') ?>
<?= $this->section('content') ?>

<?php
$statusColors = [
    'active'   => 'bg-green-500/10 text-green-400 border-green-500/20',
    'inactive' => 'bg-red-500/10 text-red-400 border-red-500/20',
];
?>

<?php $this->section('header_actions') ?>
    <?php if (can('vouchers.create')): ?>
    <a href="<?= base_url('owner/vouchers/create') ?>"
       class="inline-flex items-center gap-2 bg-primary hover:bg-red-700 text-white text-sm font-medium px-4 py-2 rounded-lg shadow shadow-primary/30 transition-all">
        <i class="fa-solid fa-plus"></i> Add New Voucher
    </a>
    <?php endif; ?>
<?php $this->endSection() ?>

<!-- Filters -->
<form method="GET" action="" class="flex flex-col sm:flex-row gap-3 mb-6 bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 p-4 rounded-xl">
    <div class="flex-1 relative">
        <label class="block text-xs font-medium text-zinc-600 mb-1">Search Code</label>
        <div class="relative">
            <i class="fa-solid fa-search absolute left-3 top-1/2 -translate-y-1/2 text-zinc-600"></i>
            <input type="text" name="search" value="<?= esc($filters['search'] ?? '') ?>"
                   placeholder="Enter voucher code..."
                   class="w-full pl-9 pr-4 py-2 bg-card border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary placeholder-zinc-500 transition-colors uppercase">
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
        <a href="<?= base_url('owner/vouchers') ?>" class="bg-card border border-zinc-700 hover:bg-card text-zinc-600 text-sm px-4 py-2 rounded-lg transition-colors text-center h-[38px] flex items-center">Reset</a>
    </div>
</form>

<!-- Table -->
<div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-xl overflow-hidden shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-card/70 border-b border-zinc-800">
                <tr>
                    <th class="text-left px-6 py-4 font-medium text-zinc-600">Voucher Code</th>
                    <th class="text-left px-6 py-4 font-medium text-zinc-600">Discount</th>
                    <th class="text-left px-6 py-4 font-medium text-zinc-600">Usage / Quota</th>
                    <th class="text-left px-6 py-4 font-medium text-zinc-600">Validity Period</th>
                    <th class="text-left px-6 py-4 font-medium text-zinc-600">Status</th>
                    <th class="text-right px-6 py-4 font-medium text-zinc-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-800">
                <?php if (empty($vouchers)): ?>
                <tr>
                    <td colspan="6" class="text-center py-16 text-zinc-600">
                        <i class="fa-solid fa-ticket text-4xl mb-3 block opacity-30"></i>
                        No vouchers found.
                    </td>
                </tr>
                <?php endif; ?>
                <?php foreach ($vouchers as $voucher): ?>
                <?php 
                    $today = date('Y-m-d');
                    $isExpired = $today > $voucher->end_date;
                    $vStatus = $voucher->status ?? 'active';
                ?>
                <tr class="hover:bg-card/40 transition-colors <?= $isExpired ? 'opacity-60' : '' ?>">
                    <td class="px-6 py-4">
                        <a href="<?= base_url('owner/vouchers/' . $voucher->id) ?>" class="inline-block bg-card text-white font-mono font-bold px-3 py-1.5 rounded border border-zinc-700 tracking-wider hover:border-primary transition-colors">
                            <?= esc($voucher->code) ?>
                        </a>
                        <?php if($isExpired): ?>
                            <span class="block text-xs text-red-500 mt-1">Expired</span>
                        <?php elseif($vStatus === 'inactive'): ?>
                            <span class="block text-xs text-zinc-600 mt-1">Inactive</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-4">
                        <?php if ($voucher->type === 'percentage'): ?>
                            <p class="font-bold text-white"><?= (float)$voucher->discount_value ?>% OFF</p>
                            <?php if (!empty($voucher->max_discount)): ?>
                                <p class="text-xs text-zinc-600">Up to Rp <?= number_format($voucher->max_discount, 0, ',', '.') ?></p>
                            <?php endif; ?>
                        <?php else: ?>
                            <p class="font-bold text-white">Rp <?= number_format($voucher->discount_value, 0, ',', '.') ?> OFF</p>
                        <?php endif; ?>
                        
                        <?php if (!empty($voucher->min_purchase) && $voucher->min_purchase > 0): ?>
                            <p class="text-xs text-blue-400 mt-0.5">Min: Rp <?= number_format($voucher->min_purchase, 0, ',', '.') ?></p>
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-4">
                        <?php if (!empty($voucher->usage_limit)): ?>
                            <span class="text-zinc-500 font-medium">/ <?= $voucher->usage_limit ?> global</span>
                        <?php else: ?>
                            <span class="text-zinc-600 italic text-xs">Unlimited</span>
                        <?php endif; ?>
                        <?php if (!empty($voucher->usage_per_user)): ?>
                            <p class="text-xs text-yellow-400 mt-1"><?= $voucher->usage_per_user ?>x per user</p>
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-4">
                        <p class="text-zinc-500"><?= date('d M Y, H:i', strtotime($voucher->start_date)) ?></p>
                        <p class="text-zinc-600 text-xs text-center my-0.5">to</p>
                        <p class="text-zinc-500"><?= date('d M Y, H:i', strtotime($voucher->end_date)) ?></p>
                    </td>
                    <td class="px-6 py-4">
                        <?php
                            $badge = match($vStatus) {
                                'inactive' => 'bg-card text-zinc-600 border border-zinc-700',
                                default    => $isExpired ? 'bg-red-500/10 text-red-400 border border-red-500/20' : 'bg-green-500/10 text-green-400 border border-green-500/20',
                            };
                            $label = $vStatus === 'inactive' ? 'Inactive' : ($isExpired ? 'Expired' : 'Active');
                        ?>
                        <span class="text-xs font-medium px-2.5 py-1 rounded-full <?= $badge ?>"><?= $label ?></span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex justify-end items-center gap-2">
                            <a href="<?= base_url('owner/vouchers/'.$voucher->id) ?>" class="p-1.5 rounded-lg bg-card hover:bg-card text-zinc-600 hover:text-white transition-colors" title="View Detail">
                                <i class="fa-solid fa-eye text-xs"></i>
                            </a>
                            <?php if (can('vouchers.edit')): ?>
                            <a href="<?= base_url('owner/vouchers/edit/'.$voucher->id) ?>" class="p-1.5 rounded-lg bg-card hover:bg-blue-500/20 text-zinc-600 hover:text-blue-400 transition-colors" title="Edit">
                                <i class="fa-solid fa-pen text-xs"></i>
                            </a>
                            <?php endif; ?>
                            <?php if (can('vouchers.delete')): ?>
                            <form action="<?= base_url('owner/vouchers/delete/'.$voucher->id) ?>" method="POST" class="inline" onsubmit="return confirm('Delete this voucher?')">
                                <?= csrf_field() ?>
                                <button type="submit" class="p-1.5 rounded-lg bg-card hover:bg-red-500/20 text-zinc-600 hover:text-red-400 transition-colors" title="Delete">
                                    <i class="fa-solid fa-trash text-xs"></i>
                                </button>
                            </form>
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
