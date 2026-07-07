<?= $this->extend('layouts/customer') ?>
<?= $this->section('title') ?>Our Cinemas<?= $this->endSection() ?>

<?= $this->section('head') ?>
<meta name="description" content="Temukan lokasi bioskop Cinema Express terdekat. Nikmati pengalaman menonton film terbaik dengan teknologi audio-visual premium.">
<meta property="og:title" content="Our Cinemas — Cinema Express">
<meta property="og:description" content="Temukan lokasi bioskop Cinema Express terdekat dan film-film yang sedang tayang.">
<meta property="og:type" content="website">
<?= $this->endSection() ?>

<?= $this->section('full_width_content') ?>

<style>
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(20px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    .cinema-card { animation: fadeUp 0.5s ease-out both; }
    .cinema-card:nth-child(1) { animation-delay: 0.05s; }
    .cinema-card:nth-child(2) { animation-delay: 0.12s; }
    .cinema-card:nth-child(3) { animation-delay: 0.19s; }
    .cinema-card:nth-child(4) { animation-delay: 0.26s; }
    .cinema-card:nth-child(5) { animation-delay: 0.33s; }
    .cinema-card:nth-child(6) { animation-delay: 0.40s; }

    .stat-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.05em;
    }
    .card-img-overlay {
        background: linear-gradient(to top, rgba(0,0,0,0.9) 0%, rgba(0,0,0,0.4) 50%, rgba(0,0,0,0.1) 100%);
    }
</style>

<!-- Hero Section -->
<div class="relative bg-black overflow-hidden py-20 pb-32">
    <div class="absolute inset-0 bg-gradient-to-br from-zinc-900 via-black to-zinc-950"></div>
    
    <!-- Cinematic glowing accents -->
    <div class="absolute top-0 right-0 w-96 h-96 bg-primary/20 rounded-full filter blur-[120px] mix-blend-screen pointer-events-none"></div>
    <div class="absolute -bottom-20 -left-20 w-80 h-80 bg-red-900/20 rounded-full filter blur-[100px] pointer-events-none"></div>
    
    <!-- Smooth bottom gradient transition -->
    <div class="absolute bottom-0 left-0 right-0 h-24 bg-gradient-to-t from-dark to-transparent pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <div class="inline-flex items-center gap-2 bg-primary/10 border border-primary/20 text-primary text-xs font-bold uppercase tracking-widest px-4 py-2 rounded-full mb-6">
            <i class="fa-solid fa-location-dot"></i>
            Lokasi Kami
        </div>
        <h1 class="text-4xl md:text-6xl font-black text-white mb-5 tracking-tight drop-shadow-lg">
            Temukan <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-red-400">Bioskop</span> Terdekat
        </h1>
        <p class="text-zinc-400 text-lg font-light max-w-2xl mx-auto">
            Nikmati pengalaman sinematik premium di semua lokasi kami. Teknologi terbaik, kenyamanan tertinggi.
        </p>

        <?php if (!empty($cinemas)): ?>
        <div class="mt-8 flex flex-wrap items-center justify-center gap-6">
            <div class="text-center">
                <div class="text-3xl font-black text-white"><?= count($cinemas) ?></div>
                <div class="text-xs text-zinc-600 uppercase tracking-widest mt-1">Lokasi</div>
            </div>
            <div class="w-px h-8 bg-card"></div>
            <div class="text-center">
                <div class="text-3xl font-black text-white"><?= array_sum(array_map(fn($c) => $c->studio_count ?? 0, $cinemas)) ?></div>
                <div class="text-xs text-zinc-600 uppercase tracking-widest mt-1">Studio</div>
            </div>
            <div class="w-px h-8 bg-card"></div>
            <div class="text-center">
                <div class="text-3xl font-black text-primary"><?= array_sum(array_map(fn($c) => $c->active_movie_count ?? 0, $cinemas)) ?></div>
                <div class="text-xs text-zinc-600 uppercase tracking-widest mt-1">Film Aktif</div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Cinema Cards -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">

    <?php if (empty($cinemas)): ?>
        <div class="text-center py-24 rounded-3xl border border-zinc-800 bg-card/30">
            <div class="w-20 h-20 rounded-full bg-card flex items-center justify-center mx-auto mb-5">
                <i class="fa-solid fa-location-dot text-3xl text-zinc-600"></i>
            </div>
            <h3 class="text-2xl font-bold text-white mb-2">Belum Ada Bioskop</h3>
            <p class="text-zinc-600 max-w-sm mx-auto">Kami sedang mempersiapkan lokasi bioskop. Nantikan kehadirannya!</p>
        </div>
    <?php else: ?>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach ($cinemas as $cinema): ?>
            <div class="cinema-card group bg-card border border-zinc-800 rounded-2xl overflow-hidden hover:border-primary/40 hover:-translate-y-2 hover:shadow-2xl hover:shadow-primary/10 transition-all duration-300 flex flex-col">

                <!-- Image header -->
                <div class="relative h-52 overflow-hidden bg-card">
                    <img src="https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?q=80&w=800&auto=format&fit=crop"
                         alt="<?= esc($cinema->name) ?>"
                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500 opacity-70">
                    <div class="card-img-overlay absolute inset-0"></div>

                    <!-- Cinema name overlay -->
                    <div class="absolute bottom-0 left-0 right-0 p-5">
                        <h3 class="text-xl font-black text-white leading-tight drop-shadow-lg"><?= esc($cinema->name) ?></h3>
                        <div class="flex items-center gap-1.5 text-zinc-500 text-sm mt-1">
                            <i class="fa-solid fa-location-dot text-primary text-xs"></i>
                            <?= esc($cinema->city_name ?? $cinema->city ?? 'N/A') ?>
                        </div>
                    </div>

                    <!-- Active badge -->
                    <div class="absolute top-4 right-4">
                        <span class="stat-pill bg-emerald-500/20 text-emerald-400 border border-emerald-500/30">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                            Aktif
                        </span>
                    </div>
                </div>

                <!-- Body -->
                <div class="p-5 flex flex-col flex-grow">
                    <!-- Address -->
                    <?php if (!empty($cinema->address)): ?>
                    <p class="text-zinc-600 text-sm leading-relaxed flex items-start gap-2.5 mb-5">
                        <i class="fa-solid fa-map-pin text-primary mt-0.5 text-xs flex-shrink-0"></i>
                        <span><?= nl2br(esc($cinema->address)) ?></span>
                    </p>
                    <?php endif; ?>

                    <!-- Stats row -->
                    <div class="flex items-center gap-3 mb-5 mt-auto">
                        <span class="stat-pill bg-card text-zinc-500 border border-zinc-700">
                            <i class="fa-solid fa-film text-primary text-[10px]"></i>
                            <?= $cinema->studio_count ?? 0 ?> Studio
                        </span>
                        <?php if (($cinema->active_movie_count ?? 0) > 0): ?>
                        <span class="stat-pill bg-primary/10 text-primary border border-primary/20">
                            <i class="fa-solid fa-ticket text-[10px]"></i>
                            <?= $cinema->active_movie_count ?> Film Tayang
                        </span>
                        <?php else: ?>
                        <span class="stat-pill bg-card/60 text-zinc-600 border border-zinc-700/50">
                            <i class="fa-solid fa-calendar-xmark text-[10px]"></i>
                            Belum Ada Jadwal
                        </span>
                        <?php endif; ?>
                    </div>

                    <!-- CTA -->
                    <a href="<?= base_url('/?cinema_id=' . $cinema->id . '#movies') ?>"
                       class="cinema-switch-btn w-full py-2.5 bg-primary/10 hover:bg-primary text-primary hover:text-white text-center rounded-xl font-bold text-sm border border-primary/20 hover:border-transparent transition-all duration-300 group-hover:shadow-lg group-hover:shadow-primary/20"
                       data-cinema-id="<?= $cinema->id ?>">
                        <i class="fa-solid fa-ticket mr-2"></i>Lihat Film & Jadwal
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

    <?php endif; ?>
</div>

<?= $this->endSection() ?>
