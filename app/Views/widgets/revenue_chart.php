<div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-xl p-6 h-[400px] flex flex-col">
    <div class="flex items-center gap-3 mb-4">
        <div class="w-10 h-10 rounded-lg bg-blue-500/10 text-blue-400 flex items-center justify-center">
            <i class="<?= esc($widget->icon ?? 'fa-solid fa-chart-line') ?> text-xl"></i>
        </div>
        <h3 class="text-zinc-100 font-medium"><?= esc($widget->title ?? 'Revenue Trend') ?></h3>
    </div>
    
    <div class="flex-1 relative w-full h-full">
        <?php if (empty($chartData['data']) || array_sum($chartData['data']) == 0): ?>
            <div class="absolute inset-0 flex items-center justify-center text-zinc-600">
                No revenue data available for the selected period.
            </div>
        <?php else: ?>
            <canvas id="revenueChart"></canvas>
        <?php endif; ?>
    </div>
</div>

<?php if (!empty($chartData['data']) && array_sum($chartData['data']) > 0): ?>
    <?php $this->section('scripts'); ?>
    <!-- Only load Chart.js once if multiple widgets use it, but this is simple enough -->
    <?php if (!isset($GLOBALS['chartjs_loaded'])): ?>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <?php $GLOBALS['chartjs_loaded'] = true; ?>
    <?php endif; ?>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('revenueChart').getContext('2d');
            
            // Format currency in JS
            const formatRupiah = (number) => {
                return new Intl.NumberFormat('id-ID', {
                    style: 'currency',
                    currency: 'IDR',
                    minimumFractionDigits: 0,
                    maximumFractionDigits: 0
                }).format(number);
            };

            const gradient = ctx.createLinearGradient(0, 0, 0, 300);
            gradient.addColorStop(0, 'rgba(59, 130, 246, 0.2)'); // blue-500
            gradient.addColorStop(1, 'rgba(59, 130, 246, 0)');

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: <?= json_encode($chartData['labels'] ?? []) ?>,
                    datasets: [{
                        label: 'Revenue',
                        data: <?= json_encode($chartData['data'] ?? []) ?>,
                        borderColor: '#3b82f6', // blue-500
                        backgroundColor: gradient,
                        borderWidth: 2,
                        pointBackgroundColor: '#18181b', // zinc-900
                        pointBorderColor: '#3b82f6',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: '#18181b', // zinc-900
                            titleColor: '#e4e4e7', // zinc-200
                            bodyColor: '#e4e4e7',
                            borderColor: '#27272a', // zinc-800
                            borderWidth: 1,
                            padding: 12,
                            callbacks: {
                                label: function(context) {
                                    return formatRupiah(context.raw);
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: '#27272a', // zinc-800
                                drawBorder: false
                            },
                            ticks: {
                                color: '#a1a1aa', // zinc-400
                                font: {
                                    size: 11
                                },
                                callback: function(value) {
                                    if (value === 0) return '0';
                                    if (value >= 1000000) return (value / 1000000).toFixed(1) + 'M';
                                    if (value >= 1000) return (value / 1000).toFixed(0) + 'K';
                                    return value;
                                }
                            }
                        },
                        x: {
                            grid: {
                                display: false,
                                drawBorder: false
                            },
                            ticks: {
                                color: '#a1a1aa', // zinc-400
                                font: {
                                    size: 11
                                },
                                maxTicksLimit: 7
                            }
                        }
                    }
                }
            });
        });
    </script>
    <?php $this->endSection(); ?>
<?php endif; ?>
