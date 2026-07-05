<?= $this->extend('layouts/customer') ?>
<?= $this->section('content') ?>

<div class="container mx-auto px-4 py-8 max-w-4xl">
    <div class="flex items-center gap-4 mb-8">
        <a href="<?= base_url('food-orders') ?>" class="w-10 h-10 rounded-full bg-card hover:bg-card text-white flex items-center justify-center transition-colors">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <h1 class="text-3xl font-bold text-white">Detail Pesanan</h1>
    </div>
<div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-2xl overflow-hidden">
        <div class="p-6 md:p-8 border-b border-zinc-800 flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-card/30">
            <div>
                <div class="text-zinc-600 text-sm mb-1">Nomor Pesanan</div>
                <div class="text-xl font-bold text-white"><?= esc($order->order_number) ?></div>
            </div>
            <div class="flex flex-col md:items-end w-full md:w-auto mt-4 md:mt-0">
                <?php if ($order->status === 'cancelled'): ?>
                    <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-medium border bg-red-500/10 text-red-400 border-red-500/20">
                        <i class="fa-solid fa-times-circle mr-2"></i> Dibatalkan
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
                    <div class="w-full md:w-[400px]">
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-xs text-zinc-600">Progres Pesanan</span>
                            <span class="text-xs font-bold text-primary"><?= $flows[$statusArray[$currentIndex]] ?></span>
                        </div>
                        <div class="flex items-center justify-between w-full relative">
                            <!-- Background line -->
                            <div class="absolute left-0 top-1/2 -translate-y-1/2 w-full h-1 bg-card z-0"></div>
                            
                            <!-- Active line -->
                            <?php 
                                $progressWidth = count($flows) > 1 ? ($currentIndex / (count($flows) - 1)) * 100 : 0; 
                            ?>
                            <div class="absolute left-0 top-1/2 -translate-y-1/2 h-1 bg-green-500 z-0 transition-all duration-500" style="width: <?= $progressWidth ?>%;"></div>

                            <?php foreach($flows as $key => $label): ?>
                                <?php 
                                    $thisIndex = array_search($key, $statusArray);
                                    $isPast = $thisIndex < $currentIndex;
                                    $isCurrent = $thisIndex === $currentIndex;
                                    $bg = $isPast ? 'bg-green-500 text-white' : ($isCurrent ? 'bg-primary text-white border-2 border-white' : 'bg-card text-zinc-600 border border-zinc-700');
                                ?>
                                <div class="relative z-10 w-6 h-6 rounded-full flex items-center justify-center <?= $bg ?> text-[10px]" title="<?= $label ?>">
                                    <?php if($isPast): ?>
                                        <i class="fa-solid fa-check"></i>
                                    <?php elseif($isCurrent): ?>
                                        <div class="w-2 h-2 bg-card rounded-full animate-pulse"></div>
                                    <?php else: ?>
                                        <div class="w-1.5 h-1.5 bg-zinc-600 rounded-full"></div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="p-6 md:p-8 space-y-8">
            <!-- Items -->
            <div>
                <h3 class="text-lg font-bold text-white mb-4">Item yang Dipesan</h3>
                <div class="divide-y divide-zinc-800 border border-zinc-800 rounded-xl overflow-hidden">
                    <?php foreach($items as $item): ?>
                        <div class="p-4 bg-card/50 flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <?php if ($item->item_image): ?>
                                    <img src="<?= base_url('uploads/food_items/' . $item->item_image) ?>" class="w-12 h-12 rounded object-cover border border-zinc-700">
                                <?php else: ?>
                                    <div class="w-12 h-12 rounded bg-card flex items-center justify-center text-zinc-600">
                                        <i class="fa-solid fa-burger"></i>
                                    </div>
                                <?php endif; ?>
                                <div>
                                    <div class="font-medium text-white"><?= esc($item->item_name) ?></div>
                                    <div class="text-sm text-zinc-600">Rp <?= number_format($item->price, 0, ',', '.') ?> &times; <?= $item->quantity ?></div>
                                </div>
                            </div>
                            <div class="font-bold text-white">
                                Rp <?= number_format($item->subtotal, 0, ',', '.') ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Details -->
                <div>
                    <h3 class="text-lg font-bold text-white mb-4">Ringkasan Pesanan</h3>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-zinc-600">Tanggal Pesan</span>
                            <span class="text-white"><?= date('d M Y, H:i', strtotime($order->created_at)) ?></span>
                        </div>
                        <?php if($order->notes): ?>
                            <div class="flex flex-col gap-1 pt-2 border-t border-zinc-800">
                                <span class="text-zinc-600">Catatan Pelanggan</span>
                                <span class="text-white bg-card p-3 rounded-lg border border-zinc-800"><?= nl2br(esc($order->notes)) ?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Payment -->
                <div>
                    <h3 class="text-lg font-bold text-white mb-4">Info Pembayaran</h3>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-zinc-600">Status Pembayaran</span>
                            <?php if ($order->payment_status === 'paid'): ?>
                                <span class="text-green-400 font-medium"><i class="fa-solid fa-check-circle mr-1"></i> Dibayar</span>
                            <?php elseif ($order->payment_status === 'failed' || $order->payment_status === 'expired'): ?>
                                <span class="text-red-400 font-medium"><i class="fa-solid fa-times-circle mr-1"></i> <?= ucfirst($order->payment_status) ?></span>
                            <?php else: ?>
                                <span class="text-yellow-500 font-medium"><i class="fa-solid fa-clock mr-1"></i> Pending</span>
                            <?php endif; ?>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-zinc-600">Metode Pembayaran</span>
                            <span class="text-white"><?= esc($order->payment_type) ?: '-' ?></span>
                        </div>
                        <div class="flex justify-between pt-3 border-t border-zinc-800">
                            <span class="text-zinc-600 font-medium">Total Tagihan</span>
                            <span class="text-xl font-bold text-primary">Rp <?= number_format($order->total_amount, 0, ',', '.') ?></span>
                        </div>
                    </div>
                    
                    <?php if ($order->payment_status === 'pending'): ?>
                        <div class="mt-6">
                            <a href="<?= base_url('food/payment/'.$order->order_number) ?>" class="w-full inline-flex items-center justify-center gap-2 bg-primary hover:bg-red-700 text-white font-bold py-3 rounded-xl transition-all shadow-lg shadow-primary/30">
                                <i class="fa-solid fa-credit-card"></i> Lanjut Pembayaran
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
