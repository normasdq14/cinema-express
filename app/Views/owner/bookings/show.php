<?= $this->extend('layouts/owner') ?>
<?= $this->section('title') ?>Booking Detail<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php $this->section('header_actions') ?>
    <a href="<?= base_url('owner/bookings') ?>" class="w-10 h-10 rounded-xl bg-card hover:bg-card text-zinc-600 flex items-center justify-center transition-colors border border-zinc-700">
        <i class="fa-solid fa-arrow-left"></i>
    </a>
<?php $this->endSection() ?>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
    
    <!-- Left Column: Details -->
    <div class="xl:col-span-2 space-y-6">
        
        <!-- Status Action Card -->
        <div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-2xl p-6 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <p class="text-xs font-semibold text-zinc-600 uppercase tracking-wider mb-2">Current Status</p>
                <?php
                    $statusColor = match($booking->status) {
                        'paid'      => 'bg-green-500/10 text-green-400 border-green-500/20',
                        'approved'  => 'bg-blue-500/10 text-blue-400 border-blue-500/20',
                        'pending'   => 'bg-yellow-500/10 text-yellow-400 border-yellow-500/20',
                        'rejected'  => 'bg-red-500/10 text-red-400 border-red-500/20',
                        'cancelled' => 'bg-red-500/10 text-red-400 border-red-500/20',
                        'expired'   => 'bg-zinc-500/10 text-zinc-600 border-zinc-500/20',
                        default     => 'bg-card text-zinc-600 border-zinc-700',
                    };
                ?>
                <span class="px-4 py-1.5 text-sm font-bold uppercase tracking-wider rounded-lg border <?= $statusColor ?>">
                    <?= esc($booking->status) ?>
                </span>
            </div>
            
            <form action="<?= base_url('owner/bookings/' . $booking->id . '/status') ?>" method="POST" class="flex gap-3 items-end">
                <?= csrf_field() ?>
                <div>
                    <label class="block text-xs font-semibold text-zinc-600 uppercase tracking-wider mb-2">Change Status</label>
                    <select name="status" class="px-4 py-2 bg-card border border-zinc-700 text-sm text-white rounded-xl focus:outline-none focus:border-primary">
                        <option value="pending" <?= $booking->status === 'pending' ? 'selected' : '' ?>>Pending</option>
                        <option value="paid" <?= $booking->status === 'paid' ? 'selected' : '' ?>>Paid (Valid)</option>
                        <option value="approved" <?= $booking->status === 'approved' ? 'selected' : '' ?>>Approved</option>
                        <option value="rejected" <?= $booking->status === 'rejected' ? 'selected' : '' ?>>Rejected</option>
                        <option value="cancelled" <?= $booking->status === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                    </select>
                </div>
                <button type="submit" class="bg-primary hover:bg-red-700 text-white px-5 py-2 rounded-xl text-sm font-medium transition-colors shadow-lg shadow-primary/20">
                    Update
                </button>
            </form>
        </div>

        <!-- Movie & Schedule Card -->
        <div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-2xl p-6 shadow-sm flex gap-6">
            <?php if(!empty($booking->poster)): ?>
                <img src="<?= filter_var($booking->poster, FILTER_VALIDATE_URL) ? esc($booking->poster) : base_url('uploads/posters/' . $booking->poster) ?>" alt="Poster" class="w-32 h-48 object-cover rounded-xl shadow-lg">
            <?php else: ?>
                <div class="w-32 h-48 bg-card rounded-xl flex items-center justify-center text-zinc-600 text-xs border border-zinc-700">No Poster</div>
            <?php endif; ?>
            
            <div class="flex-1">
                <h2 class="text-2xl font-bold text-white mb-4"><?= esc($booking->movie_title) ?></h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-xs text-zinc-600 uppercase tracking-wider font-semibold mb-1">Cinema</p>
                        <p class="text-white text-sm font-medium"><i class="fa-solid fa-location-dot w-4 text-zinc-600"></i> <?= esc($booking->cinema_name ?? 'N/A') ?></p>
                    </div>
                    <div>
                        <p class="text-xs text-zinc-600 uppercase tracking-wider font-semibold mb-1">Studio</p>
                        <p class="text-white text-sm font-medium"><i class="fa-solid fa-door-open w-4 text-zinc-600"></i> <?= esc($booking->studio_name ?? 'N/A') ?></p>
                    </div>
                    <div>
                        <p class="text-xs text-zinc-600 uppercase tracking-wider font-semibold mb-1">Show Date</p>
                        <p class="text-white text-sm font-medium"><i class="fa-solid fa-calendar w-4 text-zinc-600"></i> <?= date('D, d M Y', strtotime($booking->show_date)) ?></p>
                    </div>
                    <div>
                        <p class="text-xs text-zinc-600 uppercase tracking-wider font-semibold mb-1">Time</p>
                        <p class="text-white text-sm font-medium"><i class="fa-solid fa-clock w-4 text-zinc-600"></i> <?= date('H:i', strtotime($booking->start_time)) ?> - <?= date('H:i', strtotime($booking->end_time)) ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Seats Information -->
        <div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-2xl p-6 shadow-sm">
            <h3 class="text-lg font-bold text-white mb-4 border-b border-zinc-800 pb-3">Reserved Seats</h3>
            <div class="flex flex-wrap gap-3">
                <?php if(!empty($booking->seats)): ?>
                    <?php foreach($booking->seats as $seat): ?>
                        <div class="bg-card border border-zinc-700 text-white font-mono font-bold px-4 py-2 rounded-lg flex flex-col items-center justify-center shadow-inner">
                            <span class="text-xs text-zinc-600 font-sans font-normal mb-1"><?= esc($seat->type) ?></span>
                            <?= esc($seat->seat_row . $seat->seat_number) ?>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-zinc-600 text-sm">No seats reserved.</p>
                <?php endif; ?>
            </div>
        </div>

    </div>

    <!-- Right Column: Customer, Payment, Logs -->
    <div class="space-y-6">
        
        <!-- Customer Info -->
        <div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-2xl p-6 shadow-sm">
            <h3 class="text-lg font-bold text-white mb-4 border-b border-zinc-800 pb-3">Customer Info</h3>
            <div class="space-y-4">
                <div>
                    <p class="text-xs text-zinc-600 uppercase tracking-wider font-semibold mb-1">Name</p>
                    <p class="text-white text-sm font-medium"><?= esc($booking->user_name ?? 'N/A') ?></p>
                </div>
                <div>
                    <p class="text-xs text-zinc-600 uppercase tracking-wider font-semibold mb-1">Email</p>
                    <p class="text-white text-sm font-medium"><?= esc($booking->user_email ?? 'N/A') ?></p>
                </div>
                <div>
                    <p class="text-xs text-zinc-600 uppercase tracking-wider font-semibold mb-1">Booking Date</p>
                    <p class="text-white text-sm font-medium"><?= date('d M Y, H:i', strtotime($booking->created_at)) ?></p>
                </div>
            </div>
        </div>

        <!-- Payment Info -->
        <div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-2xl p-6 shadow-sm">
            <h3 class="text-lg font-bold text-white mb-4 border-b border-zinc-800 pb-3">Payment Summary</h3>
            <div class="space-y-3 mb-4">
                <div class="flex justify-between items-center text-sm">
                    <span class="text-zinc-600">Total Tickets</span>
                    <span class="text-white font-bold"><?= $booking->total_tickets ?></span>
                </div>
                <div class="flex justify-between items-center text-sm">
                    <span class="text-zinc-600">Gross Total</span>
                    <span class="text-white font-medium">Rp <?= number_format($booking->total_price, 0, ',', '.') ?></span>
                </div>
                <?php if ($booking->discount_amount > 0): ?>
                <div class="flex justify-between items-center text-sm text-green-400">
                    <span>Discount (<?= esc($booking->voucher_code) ?>)</span>
                    <span class="font-medium">- Rp <?= number_format($booking->discount_amount, 0, ',', '.') ?></span>
                </div>
                <?php endif; ?>
            </div>
            <div class="pt-3 border-t border-zinc-800 flex justify-between items-center">
                <span class="text-white font-bold uppercase tracking-wider text-xs">Final Amount</span>
                <span class="text-primary font-bold text-xl">Rp <?= number_format($booking->final_amount, 0, ',', '.') ?></span>
            </div>
        </div>

        <!-- Audit Logs -->
        <div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-2xl p-6 shadow-sm">
            <h3 class="text-lg font-bold text-white mb-4 border-b border-zinc-800 pb-3">Audit Logs</h3>
            <?php if (empty($logs)): ?>
                <p class="text-sm text-zinc-600 text-center py-4">No audit logs available.</p>
            <?php else: ?>
                <div class="space-y-4 max-h-[300px] overflow-y-auto custom-scrollbar pr-2">
                    <?php foreach ($logs as $log): ?>
                        <?php 
                            $old = json_decode($log->old_values, true);
                            $new = json_decode($log->new_values, true);
                        ?>
                        <div class="relative pl-4 border-l-2 border-zinc-700 pb-4 last:pb-0">
                            <div class="absolute w-3 h-3 bg-card border-2 border-primary rounded-full -left-[7px] top-1"></div>
                            <p class="text-xs text-zinc-600 mb-1"><?= date('d M Y, H:i', strtotime($log->created_at)) ?></p>
                            <p class="text-sm text-white mb-1"><span class="font-bold"><?= esc($log->admin_name ?? 'System') ?></span> changed status:</p>
                            <div class="flex items-center gap-2 text-xs font-mono bg-card p-2 rounded border border-zinc-800">
                                <span class="text-red-400"><?= esc($old['status'] ?? 'null') ?></span>
                                <i class="fa-solid fa-arrow-right text-zinc-600"></i>
                                <span class="text-green-400"><?= esc($new['status'] ?? 'null') ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

    </div>
</div>
