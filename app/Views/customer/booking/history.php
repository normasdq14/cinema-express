<?= $this->extend('layouts/customer') ?>
<?= $this->section('content') ?>

<div class="max-w-6xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-white mb-8">Riwayat Tiket Saya</h1>

    <?= $this->include('components/alert') ?>

    <?php if (empty($bookings)): ?>
        <div class="bg-card border border-zinc-800 rounded-2xl p-12 text-center">
            <i class="fa-solid fa-ticket text-6xl text-zinc-700 mb-6"></i>
            <h3 class="text-xl font-bold text-white mb-2">Tidak ada tiket</h3>
            <p class="text-zinc-500 mb-6">Anda belum memesan film apapun.</p>
            <a href="<?= base_url('/') ?>" class="inline-block bg-primary hover:bg-red-700 text-white font-medium px-6 py-3 rounded-xl transition-all">
                Cari Film
            </a>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach($bookings as $booking): ?>
                <?php
                    $isPaid = $booking->status === 'paid';
                    $isPending = $booking->status === 'pending';
                    $isCancelled = $booking->status === 'cancelled';
                    
                    $statusColor = 'bg-card text-zinc-500 border-zinc-700';
                    if($isPaid) $statusColor = 'bg-green-500/10 text-green-400 border-green-500/20';
                    if($isPending) $statusColor = 'bg-yellow-500/10 text-yellow-400 border-yellow-500/20';
                    if($isCancelled) $statusColor = 'bg-red-500/10 text-red-400 border-red-500/20';
                ?>
                <div class="bg-card border border-zinc-800 rounded-2xl overflow-hidden hover:border-zinc-700 transition-colors group flex flex-col">
                    <div class="relative h-40 w-full overflow-hidden">
                        <?php 
                            $pUrl = $booking->poster;
                        ?>
                        <?php if(!empty($pUrl)): ?>
                            <?php $posterSrc = filter_var($pUrl, FILTER_VALIDATE_URL) ? $pUrl : base_url('uploads/posters/' . $pUrl); ?>
                            <img src="<?= $posterSrc ?>" alt="<?= esc($booking->movie_title) ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <?php else: ?>
                            <div class="w-full h-full bg-zinc-900 border-b border-zinc-800 flex flex-col items-center justify-center group-hover:scale-105 transition-transform duration-500">
                                <i class="fa-solid fa-film text-4xl text-zinc-700 mb-2"></i>
                                <span class="text-xs text-zinc-600 uppercase tracking-widest font-bold">Tanpa Poster</span>
                            </div>
                        <?php endif; ?>
                        <div class="absolute inset-0 bg-gradient-to-t from-card via-card/50 to-transparent"></div>
                        <div class="absolute bottom-4 left-5 right-5">
                            <h3 class="text-lg font-bold text-white truncate drop-shadow-md"><?= esc($booking->movie_title) ?></h3>
                        </div>
                        <div class="absolute top-4 right-4">
                            <span class="text-xs font-bold uppercase tracking-wider px-2.5 py-1 rounded-full border shadow-lg backdrop-blur-md <?= $statusColor ?>">
                                <?= esc($booking->status) ?>
                            </span>
                        </div>
                    </div>
                    
                    <div class="p-5 flex-1 flex flex-col">
                        <div class="text-sm text-zinc-500 space-y-2 mb-4 flex-1">
                            <p><i class="fa-solid fa-hashtag w-5 text-zinc-600"></i> <span class="font-mono text-zinc-400"><?= esc($booking->booking_code) ?></span></p>
                            <p><i class="fa-regular fa-calendar w-5 text-zinc-600"></i> <?= date('d M Y', strtotime($booking->show_date)) ?>, <?= date('H:i', strtotime($booking->start_time)) ?></p>
                            <p><i class="fa-solid fa-location-dot w-5 text-zinc-600"></i> <span class="truncate"><?= esc($booking->cinema_name) ?></span></p>
                            <p><i class="fa-solid fa-ticket w-5 text-zinc-600"></i> <?= $booking->total_tickets ?> Tiket</p>
                        </div>
                        
                        <div class="border-t border-zinc-800 pt-4 flex gap-2">
                            <?php if($isPending): ?>
                                <form action="<?= base_url('customer/booking/cancel/' . $booking->id) ?>" method="POST" class="flex-1 flex">
                                    <?= csrf_field() ?>
                                    <button type="submit" onclick="return confirm('Apakah Anda yakin ingin membatalkan pesanan ini?')" class="w-full text-center bg-zinc-800 hover:bg-zinc-700 border border-zinc-700 text-zinc-300 text-sm font-bold py-2 px-4 rounded-lg transition-colors">
                                        Batal
                                    </button>
                                </form>
                                <a href="<?= base_url('customer/booking/payment/' . $booking->booking_code) ?>" class="flex-1 text-center bg-primary hover:bg-red-700 text-white text-sm font-bold py-2 px-4 rounded-lg transition-colors flex items-center justify-center">
                                    Bayar
                                </a>
                            <?php endif; ?>
                            
                            <?php if($isPaid): ?>
                                <a href="<?= base_url('customer/booking/invoice/' . $booking->booking_code) ?>" class="flex-1 text-center bg-card hover:bg-zinc-700 border border-zinc-700 text-white text-sm font-medium py-2 px-4 rounded-lg transition-colors">
                                    <i class="fa-solid fa-qrcode mr-1"></i> E-Tiket
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <?php if (isset($pager)): ?>
            <div class="mt-8">
                <?= $pager->links('default', 'pagination_customer') ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
