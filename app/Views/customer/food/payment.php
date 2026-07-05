<?= $this->extend('layouts/customer') ?>
<?= $this->section('content') ?>

<div class="container mx-auto px-4 py-8 max-w-2xl">
    <div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-2xl overflow-hidden shadow-2xl">
        <div class="p-8 text-center border-b border-zinc-800 bg-card/30">
            <div class="w-16 h-16 rounded-full bg-primary/20 flex items-center justify-center mx-auto mb-4 text-primary">
                <i class="fa-solid fa-credit-card text-2xl"></i>
            </div>
            <h1 class="text-2xl font-bold text-white mb-2">Selesaikan Pembayaran Anda</h1>
            <p class="text-zinc-600">Nomor Pesanan: <span class="font-bold text-white"><?= esc($order->order_number) ?></span></p>
        </div>

        <div class="p-8 space-y-6">
            <div class="flex justify-between items-center py-4 border-b border-zinc-800">
                <span class="text-zinc-600">Total Tagihan</span>
                <span class="text-2xl font-bold text-primary">Rp <?= number_format(($order->grand_total ?? null) ?: ($order->total_amount + $order->delivery_fee), 0, ',', '.') ?></span>
            </div>

            <?php if ($order->payment_status === 'paid'): ?>
                <div class="bg-green-500/10 border border-green-500/20 rounded-xl p-6 text-center">
                    <i class="fa-solid fa-check-circle text-4xl text-green-500 mb-3"></i>
                    <h3 class="text-lg font-bold text-white mb-2">Pembayaran Selesai</h3>
                    <p class="text-green-400 mb-4">Pesanan ini telah berhasil dibayar.</p>
                    <a href="<?= base_url('food/success/' . $order->order_number) ?>" class="inline-flex items-center justify-center gap-2 bg-card hover:bg-card text-white font-bold py-3 px-6 rounded-xl transition-all">
                        Lihat Struk Digital
                    </a>
                </div>
            <?php elseif ($snapToken): ?>
                <div class="text-center pt-4 space-y-4">
                    <p class="text-sm text-zinc-600 mb-2">Klik tombol di bawah ini untuk melanjutkan pembayaran aman via Midtrans.</p>
                    <button id="pay-button" class="w-full inline-flex items-center justify-center gap-2 bg-primary hover:bg-red-700 text-white font-bold py-4 rounded-xl transition-all shadow-lg shadow-primary/30 text-lg">
                        <i class="fa-solid fa-lock"></i> Bayar Sekarang
                    </button>
                    
                    <?php if (ENVIRONMENT === 'development'): ?>
                    <button onclick="mockPayment()" class="w-full inline-flex items-center justify-center gap-2 bg-green-600 hover:bg-green-500 text-white font-bold py-4 rounded-xl transition-all shadow-lg shadow-green-600/30 text-lg">
                        <i class="fa-solid fa-bolt"></i> Mock Payment (Localhost)
                    </button>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="bg-red-500/10 border border-red-500/20 rounded-xl p-4 text-center">
                    <p class="text-red-400 font-medium">Tidak dapat memuat modul pembayaran. Silakan hubungi dukungan.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php if ($snapToken): ?>
    <!-- Midtrans Snap JS -->
    <script src="<?= $isProduction ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' ?>" data-client-key="<?= $clientKey ?>"></script>
    <script>
        document.getElementById('pay-button').onclick = function () {
            snap.pay('<?= $snapToken ?>', {
                onSuccess: function(result){
                    let postUrl = '<?= base_url('food/confirm-payment') ?>'.replace(/^http:/, window.location.protocol);
                    $.post(postUrl, {
                        order_number: '<?= esc($order->order_number) ?>',
                        '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
                    }).done(function(res) {
                        window.location.href = '<?= base_url('food/success/' . $order->order_number) ?>?transaction_status=' + (result.transaction_status || 'settlement');
                    });
                },
                onPending: function(result){
                    let postUrl = '<?= base_url('food/confirm-payment') ?>'.replace(/^http:/, window.location.protocol);
                    $.post(postUrl, {
                        order_number: '<?= esc($order->order_number) ?>',
                        '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
                    }).done(function(res) {
                        window.location.href = '<?= base_url('food/success/' . $order->order_number) ?>?transaction_status=' + (result.transaction_status || 'pending');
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

<?php if (ENVIRONMENT === 'development'): ?>
    <script>
        function mockPayment() {
            if(confirm('Ini akan menyimulasikan pembayaran F&B yang berhasil. Lanjutkan?')) {
                // Ensure URL protocol matches current window to prevent Cloudflare HTTP->HTTPS redirect
                // which drops the POST payload and changes the method to GET (causing 405 Method Not Allowed)
                let postUrl = '<?= base_url('food/mock-payment') ?>'.replace(/^http:/, window.location.protocol);
                
                $.post(postUrl, {
                    order_number: '<?= esc($order->order_number) ?>',
                    '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
                }).done(function(res) {
                    if (res.status === 'success') {
                        window.location.href = '<?= base_url('food/success/' . $order->order_number) ?>';
                    } else {
                        alert(res.error || 'Mock payment gagal');
                    }
                }).fail(function(xhr) {
                    alert('Permintaan gagal: ' + (xhr.responseJSON?.error || xhr.statusText || 'Kesalahan tidak diketahui'));
                });
            }
        }
    </script>
<?php endif; ?>

<?= $this->endSection() ?>
