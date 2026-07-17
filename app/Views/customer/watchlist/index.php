<?= $this->extend('layouts/customer') ?>

<?= $this->section('title') ?>Watchlist Saya<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 md:py-16">
    <div class="flex items-center gap-4 mb-10">
        <div class="w-12 h-12 bg-primary/20 rounded-full flex items-center justify-center text-primary">
            <i class="fa-solid fa-heart text-xl"></i>
        </div>
        <div>
            <h1 class="text-3xl font-bold text-white">Watchlist Saya</h1>
            <p class="text-zinc-600">Film yang Anda simpan untuk ditonton nanti.</p>
        </div>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-6">
        <?php if(empty($watchlists)): ?>
            <div class="col-span-full py-20 text-center border border-zinc-800 rounded-2xl bg-card/50">
                <i class="fa-solid fa-heart-crack text-5xl text-zinc-700 mb-4"></i>
                <h3 class="text-xl font-bold text-white mb-2">Watchlist Anda kosong</h3>
                <p class="text-zinc-600 mb-6">Anda belum menyimpan film apapun.</p>
                <a href="<?= base_url('movies') ?>" class="inline-flex items-center justify-center px-6 py-3 text-sm font-bold text-white bg-primary rounded-xl hover:bg-primary-dark transition">
                    Cari Film
                </a>
            </div>
        <?php else: ?>
            <?php foreach($watchlists as $item): ?>
                <div class="group relative rounded-2xl overflow-hidden bg-card border border-zinc-800 transition-transform duration-300 hover:-translate-y-2 hover:shadow-[0_10px_30px_rgba(229,9,20,0.2)]" id="watchlist-item-<?= $item->movie_id ?>">
                    <!-- Poster -->
                    <div class="aspect-[2/3] w-full bg-card relative">
                        <?php if($item->poster_url): ?>
                            <img src="<?= filter_var($item->poster_url, FILTER_VALIDATE_URL) ? esc($item->poster_url) : base_url('uploads/posters/' . $item->poster_url) ?>" alt="<?= esc($item->title) ?>" class="w-full h-full object-cover">
                        <?php else: ?>
                            <div class="flex items-center justify-center h-full text-zinc-600">Tanpa Poster</div>
                        <?php endif; ?>
                        
                        <!-- Remove from Watchlist Button -->
                        <button onclick="toggleWatchlist(<?= $item->movie_id ?>)" class="absolute top-3 right-3 w-8 h-8 rounded-full bg-black/60 backdrop-blur-md flex items-center justify-center text-primary hover:bg-primary hover:text-white transition-colors" title="Hapus dari Watchlist">
                            <i class="fa-solid fa-heart"></i>
                        </button>
                    </div>
                    
                    <!-- Content -->
                    <div class="p-4">
                        <h3 class="text-white font-bold text-lg leading-tight mb-1 truncate"><?= esc($item->title) ?></h3>
                        <div class="flex items-center justify-between text-xs text-zinc-600">
                            <span><?= esc($item->status == 'coming_soon' ? 'Coming Soon' : 'Now Playing') ?></span>
                        </div>
                    </div>
                    <a href="<?= base_url('movies/' . $item->movie_id) ?>" class="absolute inset-0 z-0"></a>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<script>
function toggleWatchlist(movieId) {
    if(!confirm('Hapus film ini dari watchlist Anda?')) return;
    
    $.ajax({
        url: '<?= base_url('customer/watchlist/toggle') ?>',
        type: 'POST',
        data: {
            movie_id: movieId,
            '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
        },
        success: function(res) {
            if (res.status === 'success') {
                $('#watchlist-item-' + movieId).fadeOut(300, function() {
                    $(this).remove();
                    if ($('.group.relative').length === 0) {
                        location.reload();
                    }
                });
            }
        },
        error: function(err) {
            alert('Gagal menghapus dari watchlist');
        }
    });
}
</script>

<?= $this->endSection() ?>
