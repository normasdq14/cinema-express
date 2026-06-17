<?= $this->extend('layouts/customer') ?>
<?= $this->section('content') ?>

<div class="max-w-6xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-white mb-8">My Tickets History</h1>

    <?= $this->include('components/alert') ?>

    <?php if (empty($bookings)): ?>
        <div class="bg-card border border-zinc-800 rounded-2xl p-12 text-center">
            <i class="fa-solid fa-ticket text-6xl text-zinc-700 mb-6"></i>
            <h3 class="text-xl font-bold text-white mb-2">No tickets found</h3>
            <p class="text-zinc-400 mb-6">You haven't booked any movies yet.</p>
            <a href="<?= base_url('/') ?>" class="inline-block bg-primary hover:bg-red-700 text-white font-medium px-6 py-3 rounded-xl transition-all">
                Browse Movies
            </a>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach($bookings as $booking): ?>
                <?php 
                    $isPaid = $booking->status === 'paid';
                    $isPending = $booking->status === 'pending';
                    
                    $statusColor = 'bg-zinc-800 text-zinc-400 border-zinc-700';
                    if($isPaid) $statusColor = 'bg-green-500/10 text-green-400 border-green-500/20';
                    if($isPending) $statusColor = 'bg-yellow-500/10 text-yellow-400 border-yellow-500/20';
                ?>
                <div class="bg-card border border-zinc-800 rounded-2xl overflow-hidden hover:border-zinc-700 transition-colors group flex flex-col">
                    <div class="relative h-40 w-full overflow-hidden">
                        <img src="<?= base_url('uploads/posters/' . $booking->poster) ?>" alt="<?= esc($booking->movie_title) ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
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
                        <div class="text-sm text-zinc-400 space-y-2 mb-4 flex-1">
                            <p><i class="fa-solid fa-hashtag w-5 text-zinc-500"></i> <span class="font-mono text-zinc-300"><?= esc($booking->booking_code) ?></span></p>
                            <p><i class="fa-regular fa-calendar w-5 text-zinc-500"></i> <?= date('d M Y', strtotime($booking->show_date)) ?>, <?= date('H:i', strtotime($booking->start_time)) ?></p>
                            <p><i class="fa-solid fa-location-dot w-5 text-zinc-500"></i> <span class="truncate"><?= esc($booking->cinema_name) ?></span></p>
                            <p><i class="fa-solid fa-ticket w-5 text-zinc-500"></i> <?= $booking->total_tickets ?> Tickets</p>
                        </div>
                        
                        <div class="border-t border-zinc-800 pt-4 flex gap-2">
                            <?php if($isPending): ?>
                                <a href="<?= base_url('customer/booking/payment/' . $booking->booking_code) ?>" class="flex-1 text-center bg-primary hover:bg-red-700 text-white text-sm font-bold py-2 px-4 rounded-lg transition-colors">
                                    Pay Now
                                </a>
                            <?php endif; ?>
                            
                            <?php if($isPaid): ?>
                                <a href="<?= base_url('customer/booking/invoice/' . $booking->booking_code) ?>" class="flex-1 text-center bg-zinc-800 hover:bg-zinc-700 border border-zinc-700 text-white text-sm font-medium py-2 px-4 rounded-lg transition-colors">
                                    <i class="fa-solid fa-qrcode mr-1"></i> E-Ticket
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
