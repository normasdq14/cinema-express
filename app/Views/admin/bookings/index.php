<?= $this->extend('layouts/admin') ?>
<?= $this->section('title') ?>Booking Management<?= $this->endSection() ?>

<?= $this->section('content') ?>



<?php
// Build query string for export (preserving current filters)
$exportQuery = http_build_query(array_filter([
    'search' => $filters['search'] ?? '',
    'status' => $filters['status'] ?? '',
    'date'   => $filters['date']   ?? '',
]));
$csvUrl = base_url('admin/bookings/export-csv') . ($exportQuery ? '?' . $exportQuery : '');
$pdfUrl = base_url('admin/bookings/export-pdf') . ($exportQuery ? '?' . $exportQuery : '');
?>

<?php $this->section('header_actions') ?>
    <div class="flex items-center gap-2 flex-shrink-0">
        <a href="<?= $csvUrl ?>" 
           class="inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-600 hover:bg-emerald-500 text-white text-sm font-semibold rounded-xl transition-colors shadow-lg shadow-emerald-900/40">
            <i class="fa-solid fa-file-csv"></i>
            Export CSV
        </a>
        <a href="<?= $pdfUrl ?>" 
           class="inline-flex items-center gap-2 px-4 py-2.5 bg-rose-700 hover:bg-rose-600 text-white text-sm font-semibold rounded-xl transition-colors shadow-lg shadow-rose-900/40">
            <i class="fa-solid fa-file-pdf"></i>
            Export PDF
        </a>
    </div>
<?php $this->endSection() ?>

<div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-2xl shadow-sm overflow-hidden mb-8">
    <div class="p-5 border-b border-zinc-800 bg-card/50">

        <form method="GET" action="" class="flex flex-col sm:flex-row gap-4">
            <div class="flex-1">
                <div class="relative">
                    <i class="fa-solid fa-search absolute left-4 top-1/2 -translate-y-1/2 text-zinc-600"></i>
                    <input type="text" name="search" value="<?= esc($filters['search'] ?? '') ?>" placeholder="Search by Booking ID, Customer, Movie..." class="w-full pl-11 pr-4 py-2.5 bg-card border border-zinc-700 text-sm text-zinc-500 rounded-xl focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all">
                </div>
            </div>
            <div class="w-full sm:w-48">
                <select name="status" class="w-full px-4 py-2.5 bg-card border border-zinc-700 text-sm text-zinc-500 rounded-xl focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all">
                    <option value="">All Statuses</option>
                    <option value="pending" <?= ($filters['status'] ?? '') === 'pending' ? 'selected' : '' ?>>Pending</option>
                    <option value="paid" <?= ($filters['status'] ?? '') === 'paid' ? 'selected' : '' ?>>Paid (Valid)</option>
                    <option value="approved" <?= ($filters['status'] ?? '') === 'approved' ? 'selected' : '' ?>>Approved</option>
                    <option value="rejected" <?= ($filters['status'] ?? '') === 'rejected' ? 'selected' : '' ?>>Rejected</option>
                    <option value="cancelled" <?= ($filters['status'] ?? '') === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                    <option value="expired" <?= ($filters['status'] ?? '') === 'expired' ? 'selected' : '' ?>>Expired</option>
                </select>
            </div>
            <div class="w-full sm:w-48">
                <input type="date" name="date" value="<?= esc($filters['date'] ?? '') ?>" class="w-full px-4 py-2.5 bg-card border border-zinc-700 text-sm text-zinc-500 rounded-xl focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all">
            </div>
            <button type="submit" class="bg-card hover:bg-card text-white px-6 py-2.5 rounded-xl font-medium transition-colors border border-zinc-700">Filter</button>
            <?php if (!empty(array_filter($filters))): ?>
                <a href="<?= base_url('admin/bookings') ?>" class="bg-card hover:bg-card text-zinc-600 hover:text-white px-4 py-2.5 rounded-xl font-medium transition-colors border border-zinc-700 flex items-center justify-center">Clear</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="overflow-x-auto custom-scrollbar">
        <table class="w-full text-left text-sm text-zinc-600">
            <thead class="text-xs text-zinc-600 uppercase bg-card/50 border-b border-zinc-800">
                <tr>
                    <th class="px-6 py-4 font-semibold">Booking ID / Date</th>
                    <th class="px-6 py-4 font-semibold">Customer</th>
                    <th class="px-6 py-4 font-semibold">Movie & Schedule</th>
                    <th class="px-6 py-4 font-semibold text-right">Amount</th>
                    <th class="px-6 py-4 font-semibold text-center">Status</th>
                    <th class="px-6 py-4 font-semibold text-center">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-800/50">
                <?php if (empty($bookings)): ?>
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-zinc-600">
                            <i class="fa-solid fa-inbox text-4xl mb-3 text-zinc-700"></i>
                            <p>No bookings found.</p>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($bookings as $b): ?>
                        <tr class="hover:bg-card/20 transition-colors group">
                            <td class="px-6 py-4">
                                <div class="font-mono font-bold text-white mb-1 text-xs"><?= esc($b->booking_code) ?></div>
                                <div class="text-xs text-zinc-600"><?= date('d M Y, H:i', strtotime($b->created_at)) ?></div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-medium text-white mb-1"><?= esc($b->user_name) ?></div>
                                <div class="text-xs text-zinc-600"><?= esc($b->user_email) ?></div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-bold text-white mb-1 truncate max-w-[200px]" title="<?= esc($b->movie_title) ?>">
                                    <?= esc($b->movie_title) ?>
                                </div>
                                <div class="text-xs text-zinc-600">
                                    <?= date('d M', strtotime($b->show_date)) ?> • <?= date('H:i', strtotime($b->start_time)) ?> | <?= esc($b->cinema_name) ?>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="font-bold text-green-400">Rp <?= number_format($b->final_amount, 0, ',', '.') ?></div>
                                <div class="text-xs text-zinc-600"><?= $b->total_tickets ?> Ticket(s)</div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <?php
                                    $statusColor = match($b->status) {
                                        'paid'      => 'bg-green-500/10 text-green-400 border-green-500/20',
                                        'approved'  => 'bg-blue-500/10 text-blue-400 border-blue-500/20',
                                        'pending'   => 'bg-yellow-500/10 text-yellow-400 border-yellow-500/20',
                                        'rejected'  => 'bg-red-500/10 text-red-400 border-red-500/20',
                                        'cancelled' => 'bg-red-500/10 text-red-400 border-red-500/20',
                                        'expired'   => 'bg-zinc-500/10 text-zinc-600 border-zinc-500/20',
                                        default     => 'bg-card text-zinc-600 border-zinc-700',
                                    };
                                ?>
                                <span class="px-3 py-1 text-[10px] font-bold uppercase tracking-wider rounded-full border <?= $statusColor ?>">
                                    <?= esc($b->status) ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <a href="<?= base_url('admin/bookings/' . $b->id) ?>" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-card text-zinc-600 hover:bg-primary hover:text-white transition-colors" title="View Details">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    <?php if ($pager && $pager->getPageCount() > 1): ?>
    <div class="p-5 border-t border-zinc-800 bg-card/30 flex justify-center">
        <?= $pager->links('default', 'admin_pagination') ?>
    </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
