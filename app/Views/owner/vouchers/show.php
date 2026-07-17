<?= $this->extend('layouts/owner') ?>
<?= $this->section('content') ?>

<?php
    $dayNames   = ['Mon' => 'Senin', 'Tue' => 'Selasa', 'Wed' => 'Rabu', 'Thu' => 'Kamis', 'Fri' => 'Jumat', 'Sat' => 'Sabtu', 'Sun' => 'Minggu'];
    $validDays  = !empty($voucher->valid_days) ? json_decode($voucher->valid_days, true) : [];
    $readableDays = !empty($validDays) ? implode(', ', array_map(fn($d) => $dayNames[$d] ?? $d, $validDays)) : 'All Days';
    $isActive   = (!isset($voucher->status) || $voucher->status === 'active');
    $today      = date('Y-m-d');
    $isExpired  = $today > $voucher->end_date;
    $isNotYet   = $today < $voucher->start_date;
    $globalUsed = count($history);
?>

<?php $this->section('header_actions') ?>
    <a href="<?= base_url('owner/vouchers/edit/' . $voucher->id) ?>"
       class="inline-flex items-center gap-2 bg-card hover:bg-card border border-zinc-700 text-zinc-500 text-sm font-medium px-4 py-2 rounded-lg transition-colors">
        <i class="fa-solid fa-edit"></i> Edit
    </a>
    <a href="<?= base_url('owner/vouchers') ?>"
       class="inline-flex items-center gap-2 bg-card hover:bg-card border border-zinc-800 text-zinc-600 text-sm font-medium px-4 py-2 rounded-lg transition-colors">
        <i class="fa-solid fa-arrow-left"></i> Back
    </a>
<?php $this->endSection() ?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">

    <!-- Stats -->
    <div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-xl p-6 flex flex-col items-center justify-center text-center">
        <?php if ($isActive && !$isExpired && !$isNotYet): ?>
            <div class="w-16 h-16 rounded-full bg-green-500/10 flex items-center justify-center text-green-400 text-2xl mb-3"><i class="fa-solid fa-circle-check"></i></div>
            <span class="text-lg font-bold text-green-400">Active</span>
            <span class="text-xs text-zinc-600 mt-1">Currently valid</span>
        <?php elseif (!$isActive): ?>
            <div class="w-16 h-16 rounded-full bg-card/30 flex items-center justify-center text-zinc-600 text-2xl mb-3"><i class="fa-solid fa-ban"></i></div>
            <span class="text-lg font-bold text-zinc-600">Inactive</span>
            <span class="text-xs text-zinc-600 mt-1">Disabled by admin</span>
        <?php elseif ($isExpired): ?>
            <div class="w-16 h-16 rounded-full bg-red-500/10 flex items-center justify-center text-red-400 text-2xl mb-3"><i class="fa-solid fa-clock-rotate-left"></i></div>
            <span class="text-lg font-bold text-red-400">Expired</span>
            <span class="text-xs text-zinc-600 mt-1">Past end date</span>
        <?php else: ?>
            <div class="w-16 h-16 rounded-full bg-yellow-500/10 flex items-center justify-center text-yellow-400 text-2xl mb-3"><i class="fa-solid fa-hourglass-start"></i></div>
            <span class="text-lg font-bold text-yellow-400">Scheduled</span>
            <span class="text-xs text-zinc-600 mt-1">Starts <?= date('d M Y', strtotime($voucher->start_date)) ?></span>
        <?php endif; ?>
        
        <?php if ($voucher->voucher_type === 'claim_required'): ?>
            <div class="mt-4 pt-4 border-t border-zinc-800 w-full flex flex-col items-center">
                <span class="text-xs font-bold text-zinc-600 uppercase tracking-wider mb-1">Claim Type</span>
                <span class="text-sm text-primary font-bold"><i class="fa-solid fa-wallet mr-1"></i> Claim Required</span>
            </div>
        <?php else: ?>
            <div class="mt-4 pt-4 border-t border-zinc-800 w-full flex flex-col items-center">
                <span class="text-xs font-bold text-zinc-600 uppercase tracking-wider mb-1">Claim Type</span>
                <span class="text-sm text-white font-bold"><i class="fa-solid fa-globe mr-1"></i> Public Code</span>
            </div>
        <?php endif; ?>
    </div>

    <div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-xl p-6 flex flex-col items-center justify-center text-center">
        <div class="text-4xl font-black text-primary mb-1"><?= $globalUsed ?></div>
        <div class="text-sm text-zinc-600">Total Uses (Checkout)</div>
        <?php if (!empty($voucher->usage_limit)): ?>
            <div class="w-full bg-card rounded-full h-1.5 mt-4">
                <div class="bg-primary h-1.5 rounded-full" style="width: <?= min(100, round($globalUsed / $voucher->usage_limit * 100)) ?>%"></div>
            </div>
            <div class="text-xs text-zinc-600 mt-2">of <?= $voucher->usage_limit ?> use quota</div>
        <?php else: ?>
            <div class="text-xs text-zinc-600 mt-2">Unlimited global use quota</div>
        <?php endif; ?>

        <?php if ($voucher->voucher_type === 'claim_required'): ?>
            <div class="mt-4 pt-4 border-t border-zinc-800 w-full flex flex-col items-center">
                <div class="text-2xl font-black text-white mb-1"><?= $voucher->total_claimed ?? 0 ?></div>
                <div class="text-xs text-zinc-600">Total Claims (Wallet)</div>
                <?php if (!empty($voucher->claim_limit)): ?>
                    <div class="text-xs text-zinc-600 mt-1">of <?= $voucher->claim_limit ?> claim quota</div>
                <?php else: ?>
                    <div class="text-xs text-zinc-600 mt-1">Unlimited claim quota</div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-xl p-6">
        <h3 class="text-sm font-semibold text-zinc-600 uppercase tracking-wider mb-4">Settings</h3>
        <ul class="space-y-3 text-sm">
            <li class="flex justify-between">
                <span class="text-zinc-600">Type</span>
                <span class="font-medium text-white"><?= ucfirst($voucher->type) ?></span>
            </li>
            <li class="flex justify-between">
                <span class="text-zinc-600">Discount</span>
                <span class="font-medium text-white">
                    <?= $voucher->type === 'percentage' ? $voucher->discount_value . '%' : 'Rp ' . number_format($voucher->discount_value, 0, ',', '.') ?>
                </span>
            </li>
            <li class="flex justify-between">
                <span class="text-zinc-600">Min Purchase</span>
                <span class="font-medium text-white"><?= !empty($voucher->min_purchase) ? 'Rp ' . number_format($voucher->min_purchase, 0, ',', '.') : '—' ?></span>
            </li>
            <li class="flex justify-between">
                <span class="text-zinc-600">Max Discount</span>
                <span class="font-medium text-white"><?= !empty($voucher->max_discount) ? 'Rp ' . number_format($voucher->max_discount, 0, ',', '.') : '—' ?></span>
            </li>
            <li class="flex justify-between">
                <span class="text-zinc-600">Per User</span>
                <span class="font-medium text-white"><?= !empty($voucher->usage_per_user) ? $voucher->usage_per_user . 'x' : 'Unlimited' ?></span>
            </li>
            <li class="flex justify-between">
                <span class="text-zinc-600">First Booking</span>
                <span class="font-medium <?= $voucher->first_booking_only ? 'text-yellow-400' : 'text-zinc-600' ?>"><?= $voucher->first_booking_only ? 'Yes' : 'No' ?></span>
            </li>
            <li class="flex justify-between">
                <span class="text-zinc-600">Valid Days</span>
                <span class="font-medium text-white text-right"><?= esc($readableDays) ?></span>
            </li>
            <li class="flex justify-between">
                <span class="text-zinc-600">Movie</span>
                <span class="font-medium text-white"><?= !empty($voucher->movie_id) ? 'ID: ' . $voucher->movie_id : 'All Movies' ?></span>
            </li>
            <li class="flex justify-between border-t border-zinc-800 pt-3">
                <span class="text-zinc-600">Valid Until</span>
                <span class="font-medium <?= $isExpired ? 'text-red-400' : 'text-white' ?>"><?= date('d M Y', strtotime($voucher->end_date)) ?></span>
            </li>
        </ul>
    </div>

</div>

<!-- Usage History Table -->
<div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-xl overflow-hidden">
    <div class="px-6 py-4 border-b border-zinc-800 flex items-center justify-between">
        <h2 class="text-base font-semibold text-white"><i class="fa-solid fa-clock-rotate-left mr-2 text-zinc-600"></i>Usage History</h2>
        <span class="text-xs text-zinc-600"><?= $globalUsed ?> record(s)</span>
    </div>

    <?php if (empty($history)): ?>
        <div class="text-center py-16 text-zinc-600">
            <i class="fa-solid fa-ticket text-4xl mb-4"></i>
            <p class="text-sm">This voucher has not been used yet.</p>
        </div>
    <?php else: ?>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-card/50 text-left">
                        <th class="px-6 py-3 text-xs font-medium text-zinc-600 uppercase tracking-wider">#</th>
                        <th class="px-6 py-3 text-xs font-medium text-zinc-600 uppercase tracking-wider">Customer</th>
                        <th class="px-6 py-3 text-xs font-medium text-zinc-600 uppercase tracking-wider">Booking ID</th>
                        <th class="px-6 py-3 text-xs font-medium text-zinc-600 uppercase tracking-wider">Movie</th>
                        <th class="px-6 py-3 text-xs font-medium text-zinc-600 uppercase tracking-wider">Discount Applied</th>
                        <th class="px-6 py-3 text-xs font-medium text-zinc-600 uppercase tracking-wider">Used At</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800">
                    <?php foreach ($history as $i => $row): ?>
                        <tr class="hover:bg-card/30 transition-colors">
                            <td class="px-6 py-4 text-zinc-600"><?= $i + 1 ?></td>
                            <td class="px-6 py-4">
                                <div class="font-medium text-white"><?= esc($row->user_name ?? '—') ?></div>
                                <div class="text-xs text-zinc-600"><?= esc($row->user_email ?? '') ?></div>
                            </td>
                            <td class="px-6 py-4">
                                <?php if (!empty($row->booking_code)): ?>
                                    <a href="<?= base_url('owner/bookings') ?>?search=<?= esc($row->booking_code) ?>" class="font-mono text-primary hover:underline text-xs"><?= esc($row->booking_code) ?></a>
                                    <div class="text-xs text-zinc-600 mt-0.5">Status: <?= esc($row->booking_status) ?></div>
                                <?php else: ?>
                                    <span class="text-zinc-600">—</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 text-zinc-500"><?= esc($row->movie_title ?? '—') ?></td>
                            <td class="px-6 py-4 text-green-400 font-medium">- Rp <?= number_format($row->discount_applied, 0, ',', '.') ?></td>
                            <td class="px-6 py-4 text-zinc-600"><?= date('d M Y, H:i', strtotime($row->used_at)) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
