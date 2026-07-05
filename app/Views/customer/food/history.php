<?= $this->extend('layouts/customer') ?>
<?= $this->section('content') ?>

<div class="container mx-auto px-4 py-8">
    <div class="flex items-center gap-4 mb-8">
        <h1 class="text-3xl font-bold text-white">Pesanan F&B Saya</h1>
    </div>
<?php if (empty($orders)): ?>
        <div class="text-center py-20 bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] rounded-2xl border border-zinc-800 max-w-2xl mx-auto">
            <div class="w-24 h-24 rounded-full bg-card/50 flex items-center justify-center mx-auto mb-6">
                <i class="fa-solid fa-receipt text-4xl text-zinc-600"></i>
            </div>
            <h2 class="text-2xl font-bold text-white mb-2">Tidak ada pesanan ditemukan</h2>
            <p class="text-zinc-600 mb-8">Anda belum memesan makanan atau minuman apapun.</p>
            <a href="<?= base_url('food/menu') ?>" class="inline-flex items-center gap-2 bg-primary hover:bg-red-700 text-white font-semibold px-8 py-3 rounded-xl transition-all shadow-lg shadow-primary/30">
                Lihat Menu
            </a>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($orders as $order): ?>
                <div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-2xl p-6 hover:border-zinc-700 transition-colors flex flex-col h-full">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <div class="text-xs text-zinc-600 mb-1"><?= date('d M Y, H:i', strtotime($order->created_at)) ?></div>
                            <div class="font-bold text-white"><?= esc($order->order_number) ?></div>
                        </div>
                        <?php if ($order->status === 'cancelled'): ?>
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium border bg-red-500/10 text-red-400 border-red-500/20">
                                Dibatalkan
                            </span>
                        <?php else: ?>
                            <?php 
                                if ($order->pickup_method === 'pickup_counter') {
                                    $flows = ['pending' => 'Pending', 'paid' => 'Dibayar', 'preparing' => 'Disiapkan', 'ready' => 'Siap', 'picked_up' => 'Diambil', 'completed' => 'Selesai'];
                                } else {
                                    $flows = ['pending' => 'Pending', 'paid' => 'Dibayar', 'preparing' => 'Disiapkan', 'out_for_delivery' => 'Diantar', 'delivered' => 'Terkirim', 'completed' => 'Selesai'];
                                }
                                $statusArray = array_keys($flows);
                                $currentIndex = array_search($order->status, $statusArray);
                                if ($currentIndex === false) $currentIndex = 0;
                            ?>
                            <div class="flex items-center gap-1 text-[10px] mt-2">
                                <?php foreach($flows as $key => $label): ?>
                                    <?php 
                                        $thisIndex = array_search($key, $statusArray);
                                        $isPast = $thisIndex < $currentIndex;
                                        $isCurrent = $thisIndex === $currentIndex;
                                        $color = $isPast ? 'text-green-500 font-bold' : ($isCurrent ? 'text-primary font-bold' : 'text-zinc-600');
                                        $icon = $isPast ? 'fa-solid fa-check-circle' : ($isCurrent ? 'fa-solid fa-circle-dot cursor-pulse' : 'fa-regular fa-circle');
                                    ?>
                                    <div class="flex items-center <?= $color ?>" title="<?= $label ?>">
                                        <i class="<?= $icon ?>"></i>
                                        <?php if($thisIndex < count($flows) - 1): ?>
                                            <div class="w-2 h-px <?= $isPast ? 'bg-green-500' : 'bg-card' ?> mx-0.5"></div>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="mb-2">
                        <?php if($order->pickup_method === 'pickup_counter'): ?>
                            <span class="text-xs bg-card text-zinc-500 px-2 py-1 rounded"><i class="fa-solid fa-store mr-1"></i> Ambil di Kasir</span>
                        <?php else: ?>
                            <span class="text-xs bg-blue-500/10 text-blue-400 px-2 py-1 rounded"><i class="fa-solid fa-couch mr-1"></i> Antar ke Kursi</span>
                        <?php endif; ?>
                    </div>

                    <div class="flex-grow">
                        <div class="flex justify-between items-center py-3 border-y border-zinc-800/50 my-4">
                            <span class="text-zinc-600 text-sm">Total</span>
                            <span class="font-bold text-primary">Rp <?= number_format($order->total_amount, 0, ',', '.') ?></span>
                        </div>
                    </div>

                    <div class="flex items-center justify-between mt-auto pt-2">
                        <?php if ($order->payment_status === 'pending'): ?>
                            <a href="<?= base_url('food/payment/'.$order->order_number) ?>" class="text-sm font-medium text-yellow-500 hover:text-yellow-400 transition-colors flex items-center gap-1.5">
                                <i class="fa-solid fa-credit-card"></i> Bayar Sekarang
                            </a>
                        <?php else: ?>
                            <span class="text-sm text-zinc-600 flex items-center gap-1.5">
                                <?php if($order->payment_status === 'paid'): ?>
                                    <i class="fa-solid fa-check-circle text-green-500"></i> Dibayar
                                <?php elseif($order->payment_status === 'failed' || $order->payment_status === 'expired'): ?>
                                    <i class="fa-solid fa-times-circle text-red-500"></i> <?= ucfirst($order->payment_status) ?>
                                <?php endif; ?>
                            </span>
                        <?php endif; ?>

                        <a href="<?= base_url('food-orders/show/'.$order->order_number) ?>" class="text-sm font-medium text-white hover:text-primary transition-colors flex items-center gap-1.5">
                            Detail <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
