<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<?php
$statusColors = [
    'active'   => 'bg-green-500/10 text-green-400 border-green-500/20',
    'inactive' => 'bg-red-500/10 text-red-400 border-red-500/20',
];
?>





<!-- Filters -->
<form method="GET" action="" class="flex flex-col sm:flex-row gap-3 mb-6 bg-card border border-zinc-800 p-4 rounded-xl">
    <div class="flex-1 relative">
        <label class="block text-xs font-medium text-zinc-500 mb-1">Search Code</label>
        <div class="relative">
            <i class="fa-solid fa-search absolute left-3 top-1/2 -translate-y-1/2 text-zinc-600"></i>
            <input type="text" name="search" value="<?= esc($filters['search'] ?? '') ?>"
                   placeholder="Enter voucher code..."
                   class="w-full pl-9 pr-4 py-2 bg-card border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary placeholder-zinc-500 transition-colors uppercase">
        </div>
    </div>
    <div class="flex-1">
        <label class="block text-xs font-medium text-zinc-500 mb-1">Status</label>
        <select name="status" class="w-full bg-card border border-zinc-700 text-sm text-zinc-400 rounded-lg px-3 py-2 focus:outline-none focus:ring-1 focus:ring-primary transition-colors">
            <option value="">All Statuses</option>
            <option value="active" <?= ($filters['status'] ?? '') === 'active' ? 'selected' : '' ?>>Active</option>
            <option value="inactive" <?= ($filters['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive</option>
        </select>
    </div>
    <div class="flex items-end gap-2">
        <button type="submit" class="bg-zinc-700 hover:bg-zinc-600 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors h-[38px]">
            <i class="fa-solid fa-filter mr-1"></i> Filter
        </button>
        <a href="<?= base_url('admin/vouchers') ?>" class="bg-card border border-zinc-700 hover:bg-card text-zinc-500 text-sm px-4 py-2 rounded-lg transition-colors text-center h-[38px] flex items-center">Reset</a>
    </div>
</form>

<!-- Table -->
<div class="bg-card border border-zinc-800 rounded-xl overflow-hidden shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-card/70 border-b border-zinc-800">
                <tr>
                    <th class="text-left px-6 py-4 font-medium text-zinc-500">Voucher Code</th>
                    <th class="text-left px-6 py-4 font-medium text-zinc-500">Discount</th>
                    <th class="text-left px-6 py-4 font-medium text-zinc-500">Usage / Quota</th>
                    <th class="text-left px-6 py-4 font-medium text-zinc-500">Validity Period</th>
                    <th class="text-left px-6 py-4 font-medium text-zinc-500">Status</th>
                    <th class="text-right px-6 py-4 font-medium text-zinc-500">Actions</th>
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
                    $now = date('Y-m-d H:i:s');
                    $isExpired = $now > $voucher->end_date;
                    $isExhausted = ($voucher->usage_limit > 0) && ($voucher->used_count >= $voucher->usage_limit);
                ?>
                <tr class="hover:bg-card/40 transition-colors <?= ($isExpired || $isExhausted) ? 'opacity-50' : '' ?>">
                    <td class="px-6 py-4">
                        <span class="inline-block bg-card text-white font-mono font-bold px-3 py-1.5 rounded border border-zinc-700 tracking-wider">
                            <?= esc($voucher->code) ?>
                        </span>
                        <?php if($isExpired): ?>
                            <span class="block text-xs text-red-500 mt-1">Expired</span>
                        <?php elseif($isExhausted): ?>
                            <span class="block text-xs text-red-500 mt-1">Quota Full</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-4">
                        <?php if ($voucher->type === 'percentage'): ?>
                            <p class="font-bold text-white"><?= (float)$voucher->discount_value ?>% OFF</p>
                            <?php if ($voucher->max_discount): ?>
                                <p class="text-xs text-zinc-500">Up to Rp <?= number_format($voucher->max_discount, 0, ',', '.') ?></p>
                            <?php endif; ?>
                        <?php else: ?>
                            <p class="font-bold text-white">Rp <?= number_format($voucher->discount_value, 0, ',', '.') ?> OFF</p>
                        <?php endif; ?>
                        
                        <?php if ($voucher->min_purchase > 0): ?>
                            <p class="text-xs text-blue-400 mt-0.5">Min. Spend: Rp <?= number_format($voucher->min_purchase, 0, ',', '.') ?></p>
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2">
                            <div class="w-full bg-card rounded-full h-2">
                                <?php $pct = ($voucher->usage_limit > 0) ? min(100, ($voucher->used_count / $voucher->usage_limit) * 100) : 0; ?>
                                <div class="bg-primary h-2 rounded-full" style="width: <?= $pct ?>%"></div>
                            </div>
                            <span class="text-xs text-zinc-400 whitespace-nowrap">
                                <?= $voucher->used_count ?> / <?= $voucher->usage_limit > 0 ? $voucher->usage_limit : '&infin;' ?>
                            </span>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <p class="text-zinc-400"><?= date('d M Y, H:i', strtotime($voucher->start_date)) ?></p>
                        <p class="text-zinc-600 text-xs text-center my-0.5">to</p>
                        <p class="text-zinc-400"><?= date('d M Y, H:i', strtotime($voucher->end_date)) ?></p>
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-xs font-medium px-2.5 py-1 rounded-full <?= $statusColors[$voucher->status] ?? 'bg-zinc-700 text-zinc-500' ?>">
                            <?= ucfirst($voucher->status) ?>
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex justify-end items-center gap-2">
                            <?php if (can('vouchers.edit')): ?>
                            <a href="<?= base_url('admin/vouchers/edit/'.$voucher->id) ?>" class="p-1.5 rounded-lg bg-card hover:bg-blue-500/20 text-zinc-500 hover:text-blue-400 transition-colors" title="Edit">
                                <i class="fa-solid fa-pen text-xs"></i>
                            </a>
                            <?php endif; ?>
                            <?php if (can('vouchers.delete')): ?>
                            <a href="<?= base_url('admin/vouchers/delete/'.$voucher->id) ?>" onclick="return confirm('Delete this voucher?')" class="p-1.5 rounded-lg bg-card hover:bg-red-500/20 text-zinc-500 hover:text-red-400 transition-colors" title="Delete">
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
