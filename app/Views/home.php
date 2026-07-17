<?= $this->extend('layouts/customer') ?>

<?= $this->section('full_width_content') ?>
<!-- Hero Section -->
<div class="relative overflow-hidden bg-black" style="min-height: 560px;">
    <!-- Cinema Background -->
    <div class="absolute inset-0 z-0 bg-cover bg-center opacity-40" style="background-image: url('<?= base_url('images/cinema_background.png') ?>');"></div>
    
    <!-- Gradients -->
    <div class="absolute inset-0 bg-gradient-to-r from-black via-black/80 to-transparent z-10"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-dark via-dark/50 to-transparent z-10"></div>

    <!-- Abstract Glow -->
    <div class="absolute inset-0 opacity-30 flex items-center justify-end z-10">
        <div class="w-96 h-96 bg-primary rounded-full filter blur-[100px]"></div>
    </div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-20 pt-24 pb-32">
        <h1 class="text-5xl md:text-7xl font-bold text-white mb-6 tracking-tight">Nikmati <br>Pengalaman Menonton <br><span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-red-400">Tak Terlupakan.</span></h1>
        <p class="text-xl text-zinc-500 max-w-xl mb-10">Pesan tiket dengan mudah, lewati antrean, dan nikmati pertunjukannya. Cinema Express membawa keajaiban layar lebar langsung ke genggaman Anda.</p>
        <a href="#movies" class="inline-flex items-center justify-center px-8 py-4 text-base font-bold text-white bg-primary rounded-full hover:bg-red-700 transition shadow-[0_0_20px_rgba(229,9,20,0.5)]">
            Jelajahi Film
        </a>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
    $nowPlaying = [];
    $comingSoon = [];
    if (!empty($movies)) {
        foreach ($movies as $m) {
            if ($m->status === 'coming_soon') {
                $comingSoon[] = $m;
            } else {
                $nowPlaying[] = $m;
            }
        }
    }
?>

<!-- Movies Section: Now Playing -->
<div id="movies" class="py-12">
    <div class="flex items-end justify-between mb-10">
        <div>
            <h2 class="text-3xl font-bold text-white">Sedang Tayang</h2>
            <p class="text-zinc-500 mt-2">Saksikan film-film blockbuster terbaru di bioskop kami</p>
        </div>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        <?php if(empty($nowPlaying)): ?>
            <div class="col-span-full py-12 text-center border border-zinc-800 rounded-2xl bg-card/50">
                <p class="text-zinc-500">Saat ini tidak ada film yang sedang tayang.</p>
            </div>
        <?php else: ?>
            <?php foreach($nowPlaying as $movie): ?>
                <div class="group relative rounded-2xl overflow-hidden bg-card border border-zinc-800 transition-transform duration-300 hover:-translate-y-2 hover:shadow-[0_10px_30px_rgba(229,9,20,0.2)]">
                    <!-- Poster -->
                    <div class="aspect-[2/3] w-full bg-card relative">
                        <?php if(!empty($movie->poster_url)): ?>
                            <?php $posterSrc = filter_var($movie->poster_url, FILTER_VALIDATE_URL) ? $movie->poster_url : base_url('uploads/posters/' . $movie->poster_url); ?>
                            <img src="<?= $posterSrc ?>" alt="<?= esc($movie->title) ?>" class="w-full h-full object-cover">
                        <?php else: ?>
                            <div class="flex items-center justify-center h-full text-zinc-600">No Poster</div>
                        <?php endif; ?>
                        
                        <!-- Overlay -->
                        <div class="absolute inset-0 bg-gradient-to-t from-black via-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-4">
                            <a href="<?= base_url('movie/' . $movie->id) ?>" class="w-full py-2 bg-primary text-white text-center rounded-lg font-medium shadow-lg hover:bg-red-600 transition">Pesan Tiket</a>
                        </div>
                    </div>
                    
                    <!-- Details -->
                    <div class="p-4">
                        <div class="flex justify-between items-start mb-2">
                            <h3 class="text-lg font-bold text-white leading-tight truncate mr-2"><?= esc($movie->title) ?></h3>
                            <span class="bg-green-500/20 text-green-500 text-xs font-bold px-2 py-1 rounded border border-green-500/30 whitespace-nowrap">Sedang Tayang</span>
                        </div>
                        <div class="flex items-center text-sm text-zinc-500">
                            <span><i class="fa-regular fa-clock mr-1"></i> <?= esc($movie->duration_minutes ?? $movie->duration) ?> min</span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<!-- Movies Section: Coming Soon -->
<?php if(!empty($comingSoon)): ?>
<div class="py-12 border-t border-zinc-800/50">
    <div class="flex items-end justify-between mb-10">
        <div>
            <h2 class="text-3xl font-bold text-white">Segera Tayang</h2>
            <p class="text-zinc-500 mt-2">Bersiaplah untuk film-film spektakuler yang akan datang</p>
        </div>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        <?php foreach($comingSoon as $movie): ?>
            <div class="group relative rounded-2xl overflow-hidden bg-card border border-zinc-800 transition-transform duration-300 hover:-translate-y-2 hover:shadow-[0_10px_30px_rgba(0,0,0,0.4)]">
                <!-- Poster -->
                <div class="aspect-[2/3] w-full bg-card relative">
                    <?php if(!empty($movie->poster_url)): ?>
                        <?php $posterSrc = filter_var($movie->poster_url, FILTER_VALIDATE_URL) ? $movie->poster_url : base_url('uploads/posters/' . $movie->poster_url); ?>
                        <img src="<?= $posterSrc ?>" alt="<?= esc($movie->title) ?>" class="w-full h-full object-cover">
                    <?php else: ?>
                        <div class="flex items-center justify-center h-full text-zinc-600">No Poster</div>
                    <?php endif; ?>
                    
                    <!-- Overlay -->
                    <div class="absolute inset-0 bg-gradient-to-t from-black via-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-4">
                        <a href="<?= base_url('movie/' . $movie->id) ?>" class="w-full py-2 bg-zinc-700 hover:bg-zinc-600 text-yellow-400 text-center rounded-lg font-medium shadow-lg transition">Lihat Detail</a>
                    </div>
                </div>
                
                <!-- Details -->
                <div class="p-4">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="text-lg font-bold text-white leading-tight truncate mr-2"><?= esc($movie->title) ?></h3>
                        <span class="bg-yellow-500/20 text-yellow-400 text-xs font-bold px-2 py-1 rounded border border-yellow-500/30 whitespace-nowrap">Segera</span>
                    </div>
                    <div class="flex items-center text-sm text-zinc-500">
                        <span><i class="fa-regular fa-clock mr-1"></i> <?= esc($movie->duration_minutes ?? $movie->duration) ?> min</span>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>
<?= $this->endSection() ?>
