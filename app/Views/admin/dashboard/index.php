<?= $this->extend('layouts/admin') ?>

<?= $this->section('title') ?>Dashboard<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Summary Stats -->
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-5 mb-8">
    <!-- Total Revenue -->
    <div class="bg-card border border-zinc-800 rounded-xl p-5 shadow-sm relative overflow-hidden group hover:border-green-500/30 transition-colors">
        <div class="absolute top-0 right-0 w-24 h-24 bg-green-500/5 rounded-full -translate-y-6 translate-x-6 group-hover:bg-green-500/10 transition-colors"></div>
        <div class="flex items-start justify-between relative">
            <div>
                <p class="text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-1.5">Total Revenue</p>
                <h3 class="text-2xl font-bold text-white">Rp <?= number_format($stats['total_revenue'], 0, ',', '.') ?></h3>
                <p class="text-xs text-green-400 mt-2 flex items-center gap-1">
                    <i class="fa-solid fa-calendar-day"></i>
                    Today: Rp <?= number_format($stats['today_revenue'], 0, ',', '.') ?>
                </p>
            </div>
            <div class="w-12 h-12 bg-green-500/10 text-green-400 rounded-xl flex items-center justify-center">
                <i class="fa-solid fa-wallet text-xl"></i>
            </div>
        </div>
    </div>

    <!-- Total Tickets -->
    <div class="bg-card border border-zinc-800 rounded-xl p-5 shadow-sm relative overflow-hidden group hover:border-primary/30 transition-colors">
        <div class="absolute top-0 right-0 w-24 h-24 bg-primary/5 rounded-full -translate-y-6 translate-x-6 group-hover:bg-primary/10 transition-colors"></div>
        <div class="flex items-start justify-between relative">
            <div>
                <p class="text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-1.5">Tickets Sold</p>
                <h3 class="text-2xl font-bold text-white"><?= number_format($stats['total_tickets']) ?></h3>
                <p class="text-xs text-primary mt-2 flex items-center gap-1">
                    <i class="fa-solid fa-calendar-day"></i>
                    Today: <?= number_format($stats['today_tickets']) ?> tickets
                </p>
            </div>
            <div class="w-12 h-12 bg-primary/10 text-primary rounded-xl flex items-center justify-center">
                <i class="fa-solid fa-ticket text-xl"></i>
            </div>
        </div>
    </div>

    <!-- Total Bookings -->
    <div class="bg-card border border-zinc-800 rounded-xl p-5 shadow-sm relative overflow-hidden group hover:border-blue-500/30 transition-colors">
        <div class="absolute top-0 right-0 w-24 h-24 bg-blue-500/5 rounded-full -translate-y-6 translate-x-6 group-hover:bg-blue-500/10 transition-colors"></div>
        <div class="flex items-start justify-between relative">
            <div>
                <p class="text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-1.5">Total Bookings</p>
                <h3 class="text-2xl font-bold text-white"><?= number_format($stats['total_bookings']) ?></h3>
                <p class="text-xs text-blue-400 mt-2 flex items-center gap-1">
                    <i class="fa-solid fa-chart-line"></i>
                    All transactions
                </p>
            </div>
            <div class="w-12 h-12 bg-blue-500/10 text-blue-400 rounded-xl flex items-center justify-center">
                <i class="fa-solid fa-receipt text-xl"></i>
            </div>
        </div>
    </div>

    <!-- Total Users -->
    <div class="bg-card border border-zinc-800 rounded-xl p-5 shadow-sm relative overflow-hidden group hover:border-yellow-500/30 transition-colors">
        <div class="absolute top-0 right-0 w-24 h-24 bg-yellow-500/5 rounded-full -translate-y-6 translate-x-6 group-hover:bg-yellow-500/10 transition-colors"></div>
        <div class="flex items-start justify-between relative">
            <div>
                <p class="text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-1.5">Registered Users</p>
                <h3 class="text-2xl font-bold text-white"><?= number_format($stats['total_users']) ?></h3>
                <p class="text-xs text-yellow-400 mt-2 flex items-center gap-1">
                    <i class="fa-solid fa-user-plus"></i>
                    All members
                </p>
            </div>
            <div class="w-12 h-12 bg-yellow-500/10 text-yellow-400 rounded-xl flex items-center justify-center">
                <i class="fa-solid fa-users text-xl"></i>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-6">
    <!-- Revenue Chart -->
    <div class="xl:col-span-2 bg-card border border-zinc-800 rounded-xl p-6 shadow-sm">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-lg font-bold text-white">Revenue Overview <span class="text-sm text-zinc-500 font-normal">(Last 30 Days)</span></h3>
        </div>
        <div class="h-72">
            <canvas id="revenueChart"></canvas>
        </div>
    </div>

    <!-- Tickets by Day of Week -->
    <div class="bg-card border border-zinc-800 rounded-xl p-6 shadow-sm">
        <h3 class="text-lg font-bold text-white mb-6">Sales by Day</h3>
        <div class="h-72">
            <canvas id="dayChart"></canvas>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-6">
    <!-- Top Movies -->
    <div class="xl:col-span-1 bg-card border border-zinc-800 rounded-xl p-6 shadow-sm">
        <h3 class="text-lg font-bold text-white mb-5">Top Movies</h3>
        <div class="space-y-4">
            <?php if (empty($topMovies)): ?>
                <p class="text-zinc-500 text-sm text-center py-4">No data yet.</p>
            <?php else: ?>
                <?php foreach ($topMovies as $i => $movie): ?>
                    <div class="flex items-center gap-4">
                        <span class="text-2xl font-black text-zinc-700 w-6 text-center"><?= $i + 1 ?></span>
                        <div class="w-10 h-14 rounded-lg overflow-hidden bg-zinc-800 shrink-0">
                            <img src="<?= base_url('uploads/posters/' . $movie->poster) ?>" alt="" class="w-full h-full object-cover">
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-bold text-white truncate"><?= esc($movie->title) ?></p>
                            <p class="text-xs text-zinc-400"><?= number_format($movie->tickets_sold) ?> tickets</p>
                        </div>
                        <p class="text-sm text-green-400 font-bold whitespace-nowrap">Rp <?= number_format($movie->revenue / 1000000, 1) ?>M</p>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Revenue by Cinema -->
    <div class="xl:col-span-1 bg-card border border-zinc-800 rounded-xl p-6 shadow-sm">
        <h3 class="text-lg font-bold text-white mb-5">Revenue per Cinema</h3>
        <div class="space-y-4">
            <?php if (empty($revenueByCinema)): ?>
                <p class="text-zinc-500 text-sm text-center py-4">No data yet.</p>
            <?php else: ?>
                <?php 
                    $maxRev = max(array_column($revenueByCinema, 'revenue'));
                ?>
                <?php foreach ($revenueByCinema as $cinema): ?>
                    <div>
                        <div class="flex justify-between text-sm mb-1.5">
                            <span class="text-white font-medium"><?= esc($cinema->cinema_name) ?></span>
                            <span class="text-zinc-400"><?= number_format($cinema->tickets) ?> tickets</span>
                        </div>
                        <div class="w-full bg-zinc-800 rounded-full h-2.5">
                            <?php $pct = $maxRev > 0 ? ($cinema->revenue / $maxRev) * 100 : 0; ?>
                            <div class="bg-gradient-to-r from-primary to-red-400 h-2.5 rounded-full transition-all" style="width: <?= $pct ?>%"></div>
                        </div>
                        <p class="text-xs text-green-400 font-bold mt-1">Rp <?= number_format($cinema->revenue, 0, ',', '.') ?></p>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Recent Bookings -->
    <div class="xl:col-span-1 bg-card border border-zinc-800 rounded-xl p-6 shadow-sm">
        <h3 class="text-lg font-bold text-white mb-5">Recent Bookings</h3>
        <div class="space-y-3 max-h-[380px] overflow-y-auto custom-scrollbar pr-1">
            <?php if (empty($recentBookings)): ?>
                <p class="text-zinc-500 text-sm text-center py-4">No bookings yet.</p>
            <?php else: ?>
                <?php foreach ($recentBookings as $bk): ?>
                    <?php
                        $statusColor = match($bk->status) {
                            'paid'    => 'bg-green-500/10 text-green-400',
                            'pending' => 'bg-yellow-500/10 text-yellow-400',
                            'failed'  => 'bg-red-500/10 text-red-400',
                            'expired' => 'bg-zinc-700/50 text-zinc-500',
                            default   => 'bg-zinc-800 text-zinc-500',
                        };
                    ?>
                    <div class="flex items-center justify-between p-3 bg-zinc-900/50 rounded-lg border border-zinc-800 hover:border-zinc-700 transition-colors">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-9 h-9 rounded-full bg-zinc-800 flex items-center justify-center text-primary shrink-0">
                                <i class="fa-solid fa-ticket text-sm"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="text-xs font-mono font-bold text-white"><?= esc($bk->booking_code) ?></p>
                                <p class="text-[11px] text-zinc-500 truncate"><?= esc($bk->movie_title) ?> · <?= esc($bk->user_name) ?></p>
                            </div>
                        </div>
                        <span class="text-[10px] font-bold uppercase px-2 py-1 rounded-full <?= $statusColor ?> whitespace-nowrap ml-2">
                            <?= esc($bk->status) ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
    Chart.defaults.color = '#71717a';
    Chart.defaults.borderColor = '#27272a';
    Chart.defaults.font.family = "'Inter', sans-serif";

    // Revenue Line Chart
    const revenueCtx = document.getElementById('revenueChart').getContext('2d');
    const revenueGradient = revenueCtx.createLinearGradient(0, 0, 0, 280);
    revenueGradient.addColorStop(0, 'rgba(229, 9, 20, 0.25)');
    revenueGradient.addColorStop(1, 'rgba(229, 9, 20, 0)');

    new Chart(revenueCtx, {
        type: 'line',
        data: {
            labels: <?= json_encode($revenueChart['labels']) ?>,
            datasets: [{
                label: 'Revenue (Rp)',
                data: <?= json_encode($revenueChart['data']) ?>,
                borderColor: '#e50914',
                backgroundColor: revenueGradient,
                borderWidth: 2.5,
                fill: true,
                tension: 0.4,
                pointRadius: 0,
                pointHoverRadius: 6,
                pointHoverBackgroundColor: '#e50914',
                pointHoverBorderColor: '#fff',
                pointHoverBorderWidth: 2,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { intersect: false, mode: 'index' },
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#18181b',
                    borderColor: '#3f3f46',
                    borderWidth: 1,
                    titleColor: '#fff',
                    bodyColor: '#a1a1aa',
                    cornerRadius: 10,
                    padding: 12,
                    callbacks: {
                        label: function(ctx) {
                            return 'Rp ' + ctx.parsed.y.toLocaleString('id-ID');
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(63,63,70,0.3)' },
                    ticks: {
                        callback: function(val) {
                            if (val >= 1000000) return 'Rp ' + (val / 1000000).toFixed(1) + 'M';
                            if (val >= 1000) return 'Rp ' + (val / 1000).toFixed(0) + 'K';
                            return 'Rp ' + val;
                        }
                    }
                },
                x: {
                    grid: { display: false },
                    ticks: { maxTicksLimit: 10 }
                }
            }
        }
    });

    // Tickets by Day Bar Chart
    const dayCtx = document.getElementById('dayChart').getContext('2d');
    new Chart(dayCtx, {
        type: 'bar',
        data: {
            labels: <?= json_encode($ticketsByDay['labels']) ?>,
            datasets: [{
                label: 'Tickets',
                data: <?= json_encode($ticketsByDay['data']) ?>,
                backgroundColor: [
                    'rgba(239,68,68,0.7)',
                    'rgba(59,130,246,0.7)',
                    'rgba(59,130,246,0.7)',
                    'rgba(59,130,246,0.7)',
                    'rgba(59,130,246,0.7)',
                    'rgba(234,179,8,0.7)',
                    'rgba(234,179,8,0.7)',
                ],
                borderRadius: 8,
                borderSkipped: false,
                maxBarThickness: 32,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#18181b',
                    borderColor: '#3f3f46',
                    borderWidth: 1,
                    cornerRadius: 10,
                    padding: 12,
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(63,63,70,0.3)' },
                    ticks: { stepSize: 1 }
                },
                x: {
                    grid: { display: false }
                }
            }
        }
    });
</script>
<?= $this->endSection() ?>
