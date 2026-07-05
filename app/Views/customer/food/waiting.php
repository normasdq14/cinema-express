<?= $this->extend('layouts/customer') ?>
<?= $this->section('content') ?>

<div class="container mx-auto px-4 py-20 max-w-lg text-center">
    <div class="bg-card border border-zinc-800 rounded-3xl p-10 shadow-2xl">
        <div class="w-20 h-20 rounded-full bg-primary/20 flex items-center justify-center mx-auto mb-6 text-primary">
            <i class="fa-solid fa-spinner fa-spin text-4xl"></i>
        </div>
        
        <h1 class="text-2xl font-bold text-white mb-4">Memverifikasi Pembayaran...</h1>
        <p class="text-zinc-600 mb-8">
            Kami sedang menunggu konfirmasi dari Midtrans untuk pesanan Anda 
            <strong class="text-white"><?= esc($order->order_number) ?></strong>.
            Ini biasanya memakan waktu beberapa detik.
        </p>

        <p class="text-sm text-zinc-600 mb-6">Halaman ini akan dimuat ulang secara otomatis.</p>

        <a href="<?= base_url('food/success/' . $order->order_number) ?>" class="inline-block bg-primary text-white font-bold py-3 px-8 rounded-xl hover:opacity-90 transition-opacity">
            Muat Ulang Sekarang
        </a>
    </div>
</div>

<script>
    setTimeout(function() {
        window.location.reload();
    }, 5000); // refresh after 5 seconds
</script>

<?= $this->endSection() ?>
