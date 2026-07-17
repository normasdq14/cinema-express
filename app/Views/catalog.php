<?= $this->extend('layouts/customer') ?>
<?= $this->section('title') ?>Katalog Film<?= $this->endSection() ?>

<?= $this->section('head') ?>
<meta name="description" content="Jelajahi daftar lengkap film yang sedang tayang dan akan datang di Cinema Express.">
<meta property="og:title" content="Katalog Film — Cinema Express">
<meta property="og:description" content="Jelajahi daftar lengkap film yang sedang tayang dan akan datang di Cinema Express.">
<meta property="og:type" content="website">
<?= $this->endSection() ?>

<?= $this->section('full_width_content') ?>

<style>
    .movie-card { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
    .movie-card:hover { transform: translateY(-8px); }
    .movie-card:hover .movie-poster { transform: scale(1.05); }
    .movie-poster-wrap::after {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(0,0,0,0.9) 0%, rgba(0,0,0,0) 50%);
        opacity: 0;
        transition: opacity 0.3s;
    }
    .movie-card:hover .movie-poster-wrap::after { opacity: 1; }
    
    /* Custom pagination styling */
    .pagination { display: flex; gap: 8px; justify-content: center; margin-top: 40px; }
    .pagination li { list-style: none; }
    .pagination li a, .pagination li span {
        display: flex; align-items: center; justify-content: center;
        min-width: 40px; height: 40px; padding: 0 12px;
        border-radius: 12px; font-weight: 700; font-size: 14px;
        background: #18181b; color: #a1a1aa; border: 1px solid #27272a;
        transition: all 0.2s;
    }
    .pagination li a:hover { background: #E50914; color: #fff; border-color: #E50914; }
    .pagination li.active a, .pagination li.active span {
        background: rgba(229, 9, 20, 0.1); color: #E50914; border-color: rgba(229, 9, 20, 0.3);
    }
</style>

<!-- Page Header -->
<div class="relative bg-black overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-br from-zinc-900 via-black to-zinc-950"></div>
    
    <!-- Cinematic glowing accents -->
    <div class="absolute top-0 right-0 w-96 h-96 bg-primary/20 rounded-full filter blur-[120px] mix-blend-screen pointer-events-none"></div>
    <div class="absolute -bottom-20 -left-20 w-80 h-80 bg-red-900/20 rounded-full filter blur-[100px] pointer-events-none"></div>
    
    <!-- Smooth bottom gradient transition -->
    <div class="absolute bottom-0 left-0 right-0 h-24 bg-gradient-to-t from-dark to-transparent pointer-events-none"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 relative z-10 pb-24">
        <h1 class="text-4xl md:text-5xl lg:text-6xl font-black text-white tracking-tight mb-4 drop-shadow-lg">
            Katalog <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-red-400">Film</span>
        </h1>
        <p class="text-zinc-400 max-w-2xl text-lg font-light">
            Temukan semua film yang sedang tayang maupun yang akan segera hadir di Cinema Express.
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="flex flex-col lg:flex-row-reverse gap-8">
        
        <!-- Sidebar Filters -->
        <div class="w-full lg:w-64 shrink-0">
            <div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-3xl p-6 sticky top-24">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-lg font-bold text-white"><i class="fa-solid fa-filter text-primary mr-2"></i>Filter</h2>
                    <?php if (array_filter($filters)): ?>
                    <a href="<?= base_url('movies') ?>" class="text-[10px] uppercase font-bold text-zinc-600 hover:text-primary transition-colors">Reset</a>
                    <?php endif; ?>
                </div>

                <form action="<?= base_url('movies') ?>" method="GET" class="space-y-6">
                    
                    <!-- Search -->
                    <div>
                        <label class="block text-xs font-bold uppercase text-zinc-600 mb-2">Cari Film</label>
                        <div class="relative">
                            <input type="text" name="q" value="<?= esc($filters['search']) ?>" placeholder="Judul film..."
                                   class="w-full bg-card border border-zinc-800 rounded-xl py-2.5 pl-9 pr-3 text-sm text-white focus:outline-none focus:border-primary transition-colors">
                            <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3.5 text-zinc-600 text-xs"></i>
                        </div>
                    </div>

                    <!-- Status -->
                    <div>
                        <label class="block text-xs font-bold uppercase text-zinc-600 mb-2">Status</label>
                        <select name="status" class="w-full bg-card border border-zinc-800 rounded-xl py-2.5 px-3 text-sm text-white focus:outline-none focus:border-primary transition-colors appearance-none">
                            <option value="">Semua Status</option>
                            <option value="now_playing" <?= $filters['status'] === 'now_playing' ? 'selected' : '' ?>>Sedang Tayang</option>
                            <option value="coming_soon" <?= $filters['status'] === 'coming_soon' ? 'selected' : '' ?>>Segera Tayang</option>
                        </select>
                    </div>

                    <!-- Genre -->
                    <div>
                        <label class="block text-xs font-bold uppercase text-zinc-600 mb-2">Genre</label>
                        <select name="genre" class="w-full bg-card border border-zinc-800 rounded-xl py-2.5 px-3 text-sm text-white focus:outline-none focus:border-primary transition-colors appearance-none">
                            <option value="">Semua Genre</option>
                            <?php foreach ($genres as $g): ?>
                            <option value="<?= $g->id ?>" <?= $filters['genre_id'] == $g->id ? 'selected' : '' ?>><?= esc($g->name) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Sort -->
                    <div>
                        <label class="block text-xs font-bold uppercase text-zinc-600 mb-2">Urutkan</label>
                        <select name="sort" class="w-full bg-card border border-zinc-800 rounded-xl py-2.5 px-3 text-sm text-white focus:outline-none focus:border-primary transition-colors appearance-none">
                            <option value="newest" <?= $filters['sort'] === 'newest' ? 'selected' : '' ?>>Terbaru</option>
                            <option value="a-z" <?= $filters['sort'] === 'a-z' ? 'selected' : '' ?>>A-Z</option>
                            <option value="z-a" <?= $filters['sort'] === 'z-a' ? 'selected' : '' ?>>Z-A</option>
                        </select>
                    </div>

                    <button type="submit" class="w-full bg-primary hover:bg-red-700 text-white font-bold py-3 rounded-xl transition-colors shadow-[0_4px_12px_rgba(229,9,20,0.2)] hover:shadow-[0_4px_16px_rgba(229,9,20,0.4)] transition-all">
                        <i class="fa-solid fa-magnifying-glass mr-2"></i>Terapkan Filter
                    </button>
                </form>
            </div>
        </div>

        <!-- Movie Grid -->
        <div class="flex-grow">
            <?php if (empty($movies)): ?>
                <div class="text-center py-20 bg-card/30 border border-zinc-800 rounded-3xl">
                    <div class="w-20 h-20 bg-card rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fa-solid fa-film text-3xl text-zinc-600"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-2">Tidak Ada Film Ditemukan</h3>
                    <p class="text-zinc-600 max-w-sm mx-auto mb-6">Coba sesuaikan filter atau kata kunci pencarian Anda untuk menemukan film yang sesuai.</p>
                    <a href="<?= base_url('movies') ?>" class="inline-flex px-5 py-2.5 bg-card hover:bg-card text-white font-bold rounded-xl transition-colors">
                        Reset Filter
                    </a>
                </div>
            <?php else: ?>
                
                <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-4 gap-4 sm:gap-6 lg:gap-8">
                    <?php foreach ($movies as $movie): ?>
                    <?php 
                        $statusClass = $movie->status === 'now_playing' ? 'bg-green-500 text-black' : 'bg-yellow-500 text-black';
                        $statusLabel = $movie->status === 'now_playing' ? 'Sedang Tayang' : 'Segera';
                    ?>
                    <a href="<?= base_url('movie/' . $movie->id) ?>" class="movie-card group block">
                        <div class="relative rounded-2xl overflow-hidden aspect-[2/3] bg-card border border-zinc-800 mb-3">
                            <div class="movie-poster-wrap w-full h-full">
                                <?php if(!empty($movie->poster_url)): ?>
                                    <?php $posterSrc = filter_var($movie->poster_url, FILTER_VALIDATE_URL) ? $movie->poster_url : base_url('uploads/posters/' . $movie->poster_url); ?>
                                    <img src="<?= $posterSrc ?>" alt="<?= esc($movie->title) ?>" class="movie-poster w-full h-full object-cover transition-transform duration-500" loading="lazy">
                                <?php else: ?>
                                    <div class="w-full h-full bg-zinc-900 flex items-center justify-center border border-zinc-800">
                                        <i class="fa-solid fa-film text-4xl text-zinc-700"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <!-- Badges -->
                            <div class="absolute top-3 inset-x-3 flex justify-between items-start z-10 pointer-events-none">
                                <span class="px-2 py-1 <?= $statusClass ?> text-[9px] font-black uppercase tracking-wider rounded-md shadow-lg shadow-black/50 backdrop-blur-md bg-opacity-90">
                                    <?= $statusLabel ?>
                                </span>
                                <?php if (!empty($movie->rating)): ?>
                                <span class="px-2 py-1 bg-black/60 text-yellow-400 border border-white/10 text-[9px] font-black uppercase rounded-md backdrop-blur-md flex items-center gap-1 shadow-lg shadow-black/50">
                                    <i class="fa-solid fa-star text-[8px]"></i> <?= esc($movie->rating) ?>
                                </span>
                                <?php endif; ?>
                            </div>

                            <!-- Age Rating -->
                            <?php if (!empty($movie->age_rating)): ?>
                                <div class="absolute bottom-3 right-3 z-10 pointer-events-none transition-opacity duration-300 opacity-0 group-hover:opacity-100">
                                    <span class="px-2 py-1 bg-card/80 text-white border border-zinc-700 text-[10px] font-bold rounded shadow-lg backdrop-blur-md">
                                        <?= esc($movie->age_rating) ?>
                                    </span>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <div>
                            <h3 class="font-bold text-white text-base leading-tight group-hover:text-primary transition-colors truncate">
                                <?= esc($movie->title) ?>
                            </h3>
                            <?php if (!empty($movie->director)): ?>
                            <p class="text-[11px] text-zinc-600 mt-1 truncate"><span class="text-zinc-600">Sutradara:</span> <?= esc($movie->director) ?></p>
                            <?php endif; ?>
                        </div>
                    </a>
                    <?php endforeach; ?>
                </div>

                <!-- Pagination -->
                <?php if ($pager->getPageCount() > 1): ?>
                    <?= $pager->links('default', 'default_full') ?>
                <?php endif; ?>
                
            <?php endif; ?>
        </div>
        
    </div>
</div>
<?= $this->endSection() ?>
