<?= $this->extend('layouts/customer') ?>
<?= $this->section('content') ?>

<div class="container mx-auto px-4 py-12 max-w-2xl">
    
    <div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-3xl overflow-hidden shadow-2xl">
        <!-- Receipt Header -->
        <div class="bg-card border-b border-zinc-800 p-8 text-center relative overflow-hidden">
            <!-- Decorative circle -->
            <div class="absolute -top-10 -right-10 w-32 h-32 bg-primary/10 rounded-full blur-2xl"></div>
            <div class="absolute -bottom-10 -left-10 w-32 h-32 bg-blue-500/10 rounded-full blur-2xl"></div>
            
            <div class="w-20 h-20 rounded-full bg-green-500/20 flex items-center justify-center mx-auto mb-4 text-green-500 relative z-10">
                <i class="fa-solid fa-check-circle text-4xl"></i>
            </div>
            
            <h1 class="text-2xl font-bold text-white mb-2 relative z-10">Pembayaran Berhasil!</h1>
            <p class="text-zinc-600 text-sm relative z-10">Pesanan <span class="font-bold text-white"><?= esc($order->order_number) ?></span></p>
        </div>

        <!-- Receipt Body -->
        <div class="p-8">
            <div class="flex justify-between items-center mb-8">
                <div>
                    <div class="text-xs text-zinc-600 mb-1">Tanggal</div>
                    <div class="text-sm font-medium text-white"><?= date('d M Y, H:i', strtotime($order->created_at)) ?></div>
                </div>
                <div class="text-right">
                    <div class="text-xs text-zinc-600 mb-1">Status</div>
                    <div class="text-sm font-medium text-green-400 capitalize"><i class="fa-solid fa-circle text-[8px] mr-1"></i> <?= esc($order->status) ?></div>
                </div>
            </div>

            <!-- QR Code Section -->
            <?php if ($order->pickup_method === 'pickup_counter'): ?>
            <div class="bg-card rounded-2xl p-6 flex flex-col items-center justify-center mb-8 border border-dashed border-zinc-700">
                <div class="bg-card p-3 rounded-xl mb-4">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=<?= urlencode($qrPayload) ?>" alt="QR Code" class="w-32 h-32">
                </div>
                <div class="text-center">
                    <div class="font-bold text-white mb-1">Ambil di Kasir</div>
                    <p class="text-xs text-zinc-600">Tunjukkan QR Code ini kepada petugas kasir untuk mengambil pesanan Anda.</p>
                </div>
            </div>
            <?php else: ?>
            <div class="bg-card rounded-2xl p-6 flex flex-col items-center justify-center mb-8 border border-dashed border-zinc-700">
                <div class="w-16 h-16 rounded-full bg-blue-500/20 flex items-center justify-center text-blue-500 mb-4">
                    <i class="fa-solid fa-couch text-2xl"></i>
                </div>
                <div class="text-center">
                    <div class="font-bold text-white mb-1">Antar ke Kursi</div>
                    <p class="text-xs text-zinc-600">Silakan menuju kursi Anda, kami akan mengantarkan pesanan ini.</p>
                </div>
            </div>
            <?php endif; ?>

            <!-- Items -->
            <div class="border-t border-b border-zinc-800/50 py-6 mb-6">
                <h3 class="text-sm font-bold text-white mb-4 uppercase tracking-wider text-zinc-600">Item Pesanan</h3>
                <div class="space-y-4">
                    <?php foreach ($items as $item): ?>
                    <div class="flex justify-between items-start">
                        <div>
                            <div class="text-white font-medium text-sm"><?= esc($item->item_name) ?></div>
                            <div class="text-xs text-zinc-600"><?= $item->quantity ?>x @ Rp <?= number_format($item->price, 0, ',', '.') ?></div>
                        </div>
                        <div class="text-white font-medium text-sm">
                            Rp <?= number_format($item->subtotal, 0, ',', '.') ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Totals -->
            <div class="space-y-3">
                <div class="flex justify-between text-sm">
                    <span class="text-zinc-600">Subtotal</span>
                    <span class="text-white font-medium">Rp <?= number_format($order->total_amount - $order->delivery_fee, 0, ',', '.') ?></span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-zinc-600">Biaya Layanan/Antar</span>
                    <span class="text-white font-medium">Rp <?= number_format($order->delivery_fee, 0, ',', '.') ?></span>
                </div>
                <div class="flex justify-between items-center pt-4 border-t border-zinc-800">
                    <span class="font-bold text-white">Total Tagihan</span>
                    <span class="text-xl font-bold text-primary">Rp <?= number_format($order->total_amount, 0, ',', '.') ?></span>
                </div>
            </div>
        </div>
        
        <!-- Actions -->
        <div class="bg-card border-t border-zinc-800 p-6 flex flex-col sm:flex-row gap-4">
            <a href="<?= base_url('food-orders') ?>" class="flex-1 inline-flex items-center justify-center gap-2 bg-card hover:bg-card text-white font-medium px-6 py-3 rounded-xl transition-all">
                <i class="fa-regular fa-file-lines"></i> Semua Pesanan
            </a>
            <a href="<?= base_url('food-orders/show/'.$order->order_number) ?>" class="flex-1 inline-flex items-center justify-center gap-2 bg-primary hover:bg-red-700 text-white font-medium px-6 py-3 rounded-xl transition-all shadow-lg shadow-primary/30">
                <i class="fa-solid fa-location-crosshairs"></i> Lacak Pesanan
            </a>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
