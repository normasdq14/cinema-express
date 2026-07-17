<?= $this->extend('layouts/customer') ?>
<?= $this->section('content') ?>

<div class="max-w-3xl mx-auto px-4 py-12 text-center">
    
    <div class="w-20 h-20 bg-green-500/20 text-green-500 rounded-full flex items-center justify-center text-4xl mx-auto mb-6">
        <i class="fa-solid fa-check"></i>
    </div>
    
    <h1 class="text-3xl font-bold text-white mb-2">Pesanan Berhasil Dibuat!</h1>
    <p class="text-zinc-500 mb-8">Kode Booking: <span class="text-white font-mono font-bold bg-card px-2 py-1 rounded"><?= esc($booking->booking_code) ?></span></p>

    <div class="bg-card border border-zinc-800 rounded-2xl p-8 max-w-xl mx-auto mb-8 shadow-xl relative overflow-hidden">
        <!-- Ticket cut effect -->
        <div class="absolute top-1/2 -left-4 w-8 h-8 bg-[#0a0a0a] rounded-full transform -translate-y-1/2"></div>
        <div class="absolute top-1/2 -right-4 w-8 h-8 bg-[#0a0a0a] rounded-full transform -translate-y-1/2"></div>
        
        <h2 class="text-xl font-bold text-white mb-6 border-b border-zinc-800 pb-4 border-dashed">Detail Pembayaran</h2>
        
        <div class="space-y-4 text-left">
            <div class="flex justify-between">
                <span class="text-zinc-500">Status</span>
                <span class="text-yellow-400 font-bold uppercase tracking-wider text-sm bg-yellow-400/10 px-3 py-1 rounded-full"><?= esc($booking->status) ?></span>
            </div>
            <div class="flex justify-between">
                <span class="text-zinc-500">Total Tiket</span>
                <span class="text-white font-medium"><?= $booking->total_tickets ?></span>
            </div>
            <div class="flex justify-between">
                <span class="text-zinc-500">Total Harga</span>
                <span class="text-white font-medium">Rp <?= number_format($booking->total_price, 0, ',', '.') ?></span>
            </div>
            <?php if(isset($foodOrder) && $foodOrder): ?>
            <div class="flex justify-between">
                <span class="text-zinc-500">Pesanan F&B (<?= esc($foodOrder->order_number) ?>)</span>
                <span class="text-white font-medium">Rp <?= number_format($foodOrder->total_amount, 0, ',', '.') ?></span>
            </div>
            <?php if($foodOrder->delivery_fee > 0): ?>
            <div class="flex justify-between">
                <span class="text-zinc-500">Ongkos Kirim</span>
                <span class="text-white font-medium">Rp <?= number_format($foodOrder->delivery_fee, 0, ',', '.') ?></span>
            </div>
            <?php endif; ?>
            <?php endif; ?>
            <?php if($booking->discount_amount > 0): ?>
            <div class="flex justify-between text-green-400">
                <span>Diskon</span>
                <span>- Rp <?= number_format($booking->discount_amount, 0, ',', '.') ?></span>
            </div>
            <?php endif; ?>
            <div class="flex justify-between border-t border-zinc-800 border-dashed pt-4 mt-4">
                <span class="text-white font-bold">Total Pembayaran</span>
                <span class="text-primary font-bold text-xl">Rp <?= number_format($booking->final_amount, 0, ',', '.') ?></span>
            </div>
        </div>
    </div>

    <div class="flex flex-col sm:flex-row justify-center gap-4">
        <!-- Midtrans integration -->
        <?php if ($snapToken): ?>
            <button id="pay-button" class="bg-primary hover:bg-red-700 text-white font-bold py-3 px-8 rounded-xl shadow-[0_5px_15px_rgba(229,9,20,0.3)] transition-all">
                <i class="fa-solid fa-credit-card mr-2"></i> Bayar Sekarang
            </button>
        <?php else: ?>
            <button disabled class="bg-zinc-700 text-zinc-500 font-bold py-3 px-8 rounded-xl cursor-not-allowed">
                <i class="fa-solid fa-credit-card mr-2"></i> Pembayaran Tidak Tersedia
            </button>
        <?php endif; ?>
        <a href="<?= base_url('customer/history') ?>" class="bg-card hover:bg-zinc-700 border border-zinc-700 text-white font-medium py-3 px-8 rounded-xl transition-all">
            Lihat Tiket Saya
        </a>
    </div>
    
    <p class="text-sm text-zinc-600 mt-8"><i class="fa-solid fa-circle-info mr-1"></i> Harap selesaikan pembayaran dalam waktu 15 menit untuk mengamankan kursi Anda.</p>
</div>

<?php if ($snapToken): ?>
    <!-- Midtrans Snap JS -->
    <script src="<?= $isProduction ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' ?>" data-client-key="<?= $clientKey ?>"></script>
    <script>
        document.getElementById('pay-button').onclick = function () {
            snap.pay('<?= $snapToken ?>', {
                onSuccess: function(result){
                    let postUrl = '<?= base_url('customer/booking/confirm-payment') ?>'.replace(/^http:/, window.location.protocol);
                    $.post(postUrl, {
                        booking_code: '<?= esc($booking->booking_code) ?>',
                        '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
                    }).done(function(res) {
                        window.location.href = '<?= base_url('customer/booking/receipt/' . $booking->booking_code) ?>?transaction_status=' + (result.transaction_status || 'settlement');
                    });
                },
                onPending: function(result){
                    let postUrl = '<?= base_url('customer/booking/confirm-payment') ?>'.replace(/^http:/, window.location.protocol);
                    $.post(postUrl, {
                        booking_code: '<?= esc($booking->booking_code) ?>',
                        '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
                    }).done(function(res) {
                        window.location.href = '<?= base_url('customer/booking/receipt/' . $booking->booking_code) ?>?transaction_status=' + (result.transaction_status || 'pending');
                    });
                },
                onError: function(result){
                    alert("Pembayaran gagal!");
                },
                onClose: function(){
                    window.location.reload();
                }
            });
        };
    </script>
<?php endif; ?>

<?= $this->endSection() ?>
