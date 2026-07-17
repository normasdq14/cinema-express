<?= $this->extend('layouts/customer') ?>

<?= $this->section('head') ?>
<style>
    @keyframes fadeUp { from { transform: translateY(20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
    @keyframes scaleIn { from { transform: scale(0.95); opacity: 0; } to { transform: scale(1); opacity: 1; } }
    .anim-fade-up   { animation: fadeUp 0.7s ease-out both; }
    .anim-scale-in  { animation: scaleIn 0.7s ease-out both; }
    .anim-delay-1   { animation-delay: 0.1s; }
    .anim-delay-2   { animation-delay: 0.22s; }
    .anim-delay-3   { animation-delay: 0.35s; }
    .anim-delay-4   { animation-delay: 0.48s; }
    
    .poster-glow {
        box-shadow:
            0 0 0 1px rgba(229,9,20,.25),
            0 8px 32px rgba(229,9,20,.35),
            0 32px 80px rgba(0,0,0,.8);
    }
    .badge-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 14px;
        border-radius: 999px;
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: .07em;
        text-transform: uppercase;
    }
    .meta-chip {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 14px;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        font-size: 0.85rem;
        font-weight: 500;
        color: #e4e4e7;
    }
    .bg-blur-poster {
        background-size: cover;
        background-position: center top;
        filter: blur(20px) brightness(0.5) saturate(1.2);
        transform: scale(1.1);
    }
    .divider-glow {
        height: 1px;
        background: linear-gradient(to right, transparent, rgba(229,9,20,.5), transparent);
    }
    .trailer-wrapper {
        position: relative;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 24px 64px rgba(0,0,0,.7), 0 0 0 1px rgba(229,9,20,.2);
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('full_width_content') ?>
<!-- ═══════════════════════════════════════════════════════════
     CINEMATIC HERO
═══════════════════════════════════════════════════════════ -->
<div class="relative w-full overflow-hidden bg-black" style="min-height: 560px;">
    
    <!-- Blurred background poster -->
    <?php if(!empty($movie->poster_url)): ?>
    <div class="absolute inset-0 z-0">
        <?php $posterSrc = filter_var($movie->poster_url, FILTER_VALIDATE_URL) ? $movie->poster_url : base_url('uploads/posters/' . $movie->poster_url); ?>
        <div class="absolute inset-0 bg-blur-poster" style="background-image: url('<?= $posterSrc ?>');"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-[#0a0a0a]/90 via-[#0a0a0a]/60 to-transparent"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-[#0a0a0a] via-[#0a0a0a]/50 to-transparent"></div>
    </div>
    <?php else: ?>
    <div class="absolute inset-0 bg-gradient-to-br from-zinc-950 to-black z-0"></div>
    <?php endif; ?>
    
    <!-- Hero content -->
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="flex flex-col lg:flex-row gap-12 items-start">

            <!-- Poster -->
            <div class="w-56 md:w-64 lg:w-72 flex-shrink-0 anim-scale-in anim-delay-1 mx-auto lg:mx-0">
                <div class="rounded-2xl overflow-hidden aspect-[2/3] poster-glow">
                    <?php if(!empty($movie->poster_url)): ?>
                        <?php $posterSrc = filter_var($movie->poster_url, FILTER_VALIDATE_URL) ? $movie->poster_url : base_url('uploads/posters/' . $movie->poster_url); ?>
                        <img src="<?= $posterSrc ?>" alt="<?= esc($movie->title) ?>" class="w-full h-full object-cover" loading="lazy">
                    <?php else: ?>
                        <div class="w-full h-full bg-zinc-900 flex items-center justify-center border border-zinc-800">
                            <i class="fa-solid fa-film text-4xl text-zinc-700"></i>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Info -->
            <div class="flex-grow">
                <!-- Status badge -->
                <div class="anim-fade-up anim-delay-1 mb-4">
                    <?php if(strtolower($movie->status) === 'now_playing'): ?>
                        <span class="badge-pill bg-green-500/20 text-green-500 border border-green-500/40">
                            <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                            Sedang Tayang
                        </span>
                    <?php else: ?>
                        <span class="badge-pill bg-yellow-500/20 text-yellow-400 border border-yellow-500/30">
                            Segera Tayang
                        </span>
                    <?php endif; ?>
                </div>

                <!-- Title -->
                <h1 class="anim-fade-up anim-delay-2 text-4xl md:text-5xl lg:text-6xl font-black text-white mb-5 leading-tight tracking-tight drop-shadow-xl">
                    <?= esc($movie->title) ?>
                </h1>

                <!-- Meta chips -->
                <div class="anim-fade-up anim-delay-2 flex flex-wrap gap-3 mb-7">
                    <span class="meta-chip">
                        <i class="fa-regular fa-clock text-primary"></i>
                        <?= esc($movie->duration) ?> min
                    </span>
                    <?php if(isset($movie->release_date) && $movie->release_date): ?>
                    <span class="meta-chip">
                        <i class="fa-solid fa-calendar text-primary"></i>
                        <?= date('d M Y', strtotime($movie->release_date)) ?>
                    </span>
                    <?php endif; ?>
                    <?php if(isset($movie->rating) && $movie->rating): ?>
                    <span class="meta-chip">
                        <i class="fa-solid fa-star text-primary"></i>
                        <?= esc($movie->rating) ?>
                    </span>
                    <?php endif; ?>
                </div>

                <!-- Watchlist Button -->
                <div class="anim-fade-up anim-delay-2 mb-8">
                    <button type="button" onclick="toggleWatchlist(<?= $movie->id ?>)" id="watchlistBtn" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full font-medium transition-colors <?= $inWatchlist ? 'bg-red-500/10 text-red-500 hover:bg-red-500/20' : 'bg-card border border-zinc-700 text-zinc-300 hover:bg-zinc-800 hover:text-white' ?>">
                        <i class="<?= $inWatchlist ? 'fa-solid' : 'fa-regular' ?> fa-heart"></i>
                        <span id="watchlistText"><?= $inWatchlist ? 'Hapus dari Watchlist' : 'Tambah ke Watchlist' ?></span>
                    </button>
                </div>

                <!-- Crew info -->
                <?php if(isset($movie->director) && $movie->director || isset($movie->actors) && $movie->actors): ?>
                <div class="anim-fade-up anim-delay-3 space-y-3 mb-8">
                    <?php if(isset($movie->director) && $movie->director): ?>
                    <div class="flex items-start gap-3">
                        <span class="text-zinc-600 text-sm font-medium w-20 shrink-0 pt-0.5">Sutradara</span>
                        <span class="text-white font-semibold text-sm"><?= esc($movie->director) ?></span>
                    </div>
                    <?php endif; ?>
                    
                    <?php if(isset($movie->actors) && $movie->actors): ?>
                    <div class="flex items-start gap-3">
                        <span class="text-zinc-600 text-sm font-medium w-20 shrink-0 pt-0.5">Pemeran</span>
                        <div class="flex flex-wrap gap-2">
                            <?php foreach(explode(',', $movie->actors) as $actor): ?>
                            <span class="text-xs font-medium text-zinc-400 bg-card/80 border border-zinc-700 px-3 py-1 rounded-full">
                                <?= esc(trim($actor)) ?>
                            </span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
                
                <!-- Synopsis -->
                <?php if($movie->description): ?>
                <div class="anim-fade-up anim-delay-4">
                    <h3 class="text-xs font-bold text-zinc-600 uppercase tracking-widest mb-3">Sinopsis</h3>
                    <p class="text-zinc-400 leading-relaxed text-base max-w-2xl">
                        <?= esc($movie->description) ?>
                    </p>
                </div>
                <?php endif; ?>
                
            </div>
        </div>
    </div>
</div>

<!-- Gradient bridge from hero to content -->
<div class="h-16 bg-gradient-to-b from-black to-transparent -mt-1 pointer-events-none" style="background: linear-gradient(to bottom, #000, transparent);"></div>

<?php 
    $embedUrl = '';
    if ($movie->trailer_url) {
        if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/i', $movie->trailer_url, $matches)) {
            if (isset($matches[1]) && strlen($matches[1]) == 11) {
                $embedUrl = 'https://www.youtube.com/embed/' . $matches[1] . '?rel=0&modestbranding=1&color=red';
            }
        }
    }
?>

<?php if($embedUrl): ?>
<!-- ═══════════════════════════════════════════════════════════
     TRAILER
═══════════════════════════════════════════════════════════ -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
    <div class="flex items-center justify-center gap-4 mb-6">
        <i class="fa-solid fa-play text-primary text-xl"></i>
        <h2 class="text-2xl font-bold text-white">Trailer Resmi</h2>
    </div>
    <div class="trailer-wrapper aspect-video w-full max-w-4xl mx-auto">
        <iframe src="<?= $embedUrl ?>" class="w-full h-full" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
    </div>
</div>
<?php endif; ?>

<?= $this->endSection() ?>


<?= $this->section('content') ?>

<?php if ($movie->status === 'coming_soon'): ?>
<div class="mt-8 mb-16">
    <div class="bg-yellow-900/10 border border-yellow-900/50 rounded-3xl p-12 text-center shadow-2xl relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-yellow-600/10 to-transparent pointer-events-none"></div>
        <div class="w-20 h-20 bg-yellow-900/30 rounded-full flex items-center justify-center mx-auto mb-6 border border-yellow-800/50 relative z-10">
            <i class="fa-solid fa-hourglass-half text-3xl text-yellow-400"></i>
        </div>
        <h2 class="text-3xl font-black text-white mb-3 relative z-10">Segera Tayang</h2>
        <p class="text-yellow-200/60 max-w-md mx-auto text-lg relative z-10">Tiket untuk film ini belum tersedia. Pantau terus pembaruannya!</p>
    </div>
</div>
<?php else: ?>
<div class="mt-8 mb-16">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-8">
        <div class="flex items-center gap-4">
            <h2 class="text-2xl font-bold text-white">Jadwal Tersedia</h2>
            <div class="hidden sm:block w-32 divider-glow"></div>
        </div>
        
        <!-- Date Selector -->
        <?php if(!empty($availableDates)): ?>
        <div class="flex gap-2 overflow-x-auto pb-2 w-full sm:w-auto hide-scrollbar">
            <?php foreach($availableDates as $date): ?>
                <?php $isActive = ($date === $selectedDate); ?>
                <a href="?date=<?= $date ?>" class="shrink-0 px-4 py-2 rounded-xl text-sm font-bold border <?= $isActive ? 'bg-primary border-primary text-white shadow-lg shadow-primary/20' : 'bg-card border-zinc-700 text-zinc-400 hover:border-zinc-500 hover:text-white' ?> transition-all">
                    <?= date('D, d M', strtotime($date)) ?>
                </a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
    
    <?php if(empty($cinemas)): ?>
        <div class="bg-card border border-zinc-800 rounded-2xl p-10 text-center text-zinc-500 shadow-xl">
            <div class="w-16 h-16 bg-zinc-900 rounded-full flex items-center justify-center mx-auto mb-4 border border-zinc-800">
                <i class="fa-solid fa-calendar-xmark text-2xl"></i>
            </div>
            <p class="text-lg">Tidak ada jadwal tersedia pada <strong class="text-zinc-300"><?= date('d M Y', strtotime($selectedDate ?? date('Y-m-d'))) ?></strong>.</p>
            <p class="text-sm mt-1">Silakan coba pilih tanggal lain.</p>
        </div>
    <?php else: ?>
        <div class="space-y-6">
            <?php foreach($cinemas as $cinemaName => $cinemaSchedules): ?>
                <div class="bg-card/50 backdrop-blur-sm border border-zinc-800 rounded-2xl overflow-hidden shadow-lg">
                    <div class="px-6 py-4 bg-zinc-900/50 border-b border-zinc-800 flex items-center gap-3">
                        <i class="fa-solid fa-location-dot text-primary"></i>
                        <h3 class="font-bold text-white text-lg"><?= esc($cinemaName) ?></h3>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
                            <?php foreach($cinemaSchedules as $schedule): ?>
                                <?php 
                                    $scheduleTime = strtotime($selectedDate . ' ' . $schedule->start_time);
                                    $isMissed = $scheduleTime < time();
                                ?>
                                <?php if ($isMissed): ?>
                                    <div class="group block border border-zinc-800/50 rounded-xl p-3 text-center bg-card/20 opacity-50 cursor-not-allowed relative overflow-hidden">
                                        <p class="text-xl font-black text-zinc-600 mb-1 relative z-10">
                                            <?= date('H:i', strtotime($schedule->start_time)) ?>
                                        </p>
                                        <p class="text-xs text-zinc-700 font-medium relative z-10"><?= esc($schedule->studio_name) ?> (<?= esc($schedule->studio_type) ?>)</p>
                                        <p class="text-[10px] uppercase text-zinc-600 font-bold mt-2 relative z-10 tracking-widest">Berakhir</p>
                                    </div>
                                <?php else: ?>
                                    <a href="<?= base_url('customer/booking/seat-selection/' . $schedule->id) ?>" class="group block border border-zinc-700 hover:border-primary rounded-xl p-3 text-center transition-all hover:shadow-lg hover:shadow-primary/20 bg-card hover:bg-zinc-800 relative overflow-hidden">
                                        <div class="absolute inset-0 bg-gradient-to-t from-primary/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                                        <p class="text-xl font-black text-white group-hover:text-primary transition-colors mb-1 relative z-10">
                                            <?= date('H:i', strtotime($schedule->start_time)) ?>
                                        </p>
                                        <p class="text-xs text-zinc-400 font-medium relative z-10"><?= esc($schedule->studio_name) ?> (<?= esc($schedule->studio_type) ?>)</p>
                                        <p class="text-xs text-primary font-bold mt-2 relative z-10">Rp <?= number_format($schedule->price, 0, ',', '.') ?></p>
                                    </a>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?php endif; ?>

<!-- ═══════════════════════════════════════════════════════════
     SIMILAR MOVIES (REKOMENDASI FILM SERUPA)
═══════════════════════════════════════════════════════════ -->
<?php if(!empty($similarMovies)): ?>
<div class="mt-16 mb-16 border-t border-zinc-800/50 pt-12">
    <div class="flex items-center gap-4 mb-8">
        <h2 class="text-2xl font-bold text-white">Film Serupa</h2>
        <div class="flex-1 divider-glow"></div>
    </div>
    
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        <?php foreach($similarMovies as $simMovie): ?>
            <div class="group relative rounded-2xl overflow-hidden bg-card border border-zinc-800 transition-transform duration-300 hover:-translate-y-2 hover:shadow-[0_10px_30px_rgba(229,9,20,0.2)]">
                <!-- Poster -->
                <div class="aspect-[2/3] w-full bg-card relative">
                    <?php if(!empty($simMovie->poster_url)): ?>
                        <?php $posterSrc = filter_var($simMovie->poster_url, FILTER_VALIDATE_URL) ? $simMovie->poster_url : base_url('uploads/posters/' . $simMovie->poster_url); ?>
                        <img src="<?= $posterSrc ?>" alt="<?= esc($simMovie->title) ?>" class="w-full h-full object-cover">
                    <?php else: ?>
                        <div class="flex items-center justify-center h-full text-zinc-600 border-b border-zinc-800">
                            <i class="fa-solid fa-film text-2xl"></i>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Overlay -->
                    <div class="absolute inset-0 bg-gradient-to-t from-black via-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-4">
                        <a href="<?= base_url('movie/' . $simMovie->id) ?>" class="w-full py-2 bg-primary text-white text-center rounded-lg font-medium shadow-lg hover:bg-red-600 transition">Lihat Detail</a>
                    </div>
                </div>
                
                <!-- Details -->
                <div class="p-4">
                    <h3 class="text-base font-bold text-white leading-tight truncate mb-1"><?= esc($simMovie->title) ?></h3>
                    <div class="flex items-center text-xs text-zinc-500">
                        <span><i class="fa-regular fa-clock mr-1"></i> <?= esc($simMovie->duration ?? $simMovie->duration_minutes) ?> min</span>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<style>
    .hide-scrollbar::-webkit-scrollbar { display: none; }
    .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
</style>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    function toggleWatchlist(movieId) {
        // Prevent action if not logged in
        <?php if (!session('isLoggedIn')): ?>
            window.location.href = '<?= base_url('login') ?>';
            return;
        <?php endif; ?>

        const btn = $('#watchlistBtn');
        const textSpan = $('#watchlistText');
        const icon = btn.find('i');

        // Disable button during request
        btn.prop('disabled', true);

        $.post('<?= base_url("customer/watchlist/toggle") ?>', {
            <?= csrf_token() ?>: '<?= csrf_hash() ?>',
            movie_id: movieId
        }, function(response) {
            if (response.status === 'success') {
                if (response.action === 'added') {
                    btn.removeClass('bg-card border-zinc-700 text-zinc-300 hover:bg-zinc-800 hover:text-white')
                       .addClass('bg-red-500/10 text-red-500 hover:bg-red-500/20');
                    icon.removeClass('fa-regular').addClass('fa-solid');
                    textSpan.text('Hapus dari Watchlist');
                } else {
                    btn.removeClass('bg-red-500/10 text-red-500 hover:bg-red-500/20')
                       .addClass('bg-card border border-zinc-700 text-zinc-300 hover:bg-zinc-800 hover:text-white');
                    icon.removeClass('fa-solid').addClass('fa-regular');
                    textSpan.text('Tambah ke Watchlist');
                }
            } else {
                alert(response.message || 'An error occurred.');
            }
        }).fail(function(xhr) {
            if (xhr.status === 401) {
                window.location.href = '<?= base_url('login') ?>';
            } else {
                alert('Failed to update watchlist. Please try again.');
            }
        }).always(function() {
            btn.prop('disabled', false);
        });
    }
</script>
<?= $this->endSection() ?>
