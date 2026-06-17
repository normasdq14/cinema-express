<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<?php
$statusMap = [
    'now_playing'  => ['label' => 'Now Playing',  'class' => 'bg-green-500/10 text-green-400 border-green-500/20'],
    'coming_soon'  => ['label' => 'Coming Soon',  'class' => 'bg-yellow-500/10 text-yellow-400 border-yellow-500/20'],
    'archived'     => ['label' => 'Archived',     'class' => 'bg-zinc-500/10 text-zinc-400 border-zinc-500/20'],
];
?>

<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-white">Movie Management</h1>
        <nav class="text-sm text-zinc-500 mt-1">
            <i class="fa-solid fa-house mr-1"></i>
            <a href="<?= base_url('admin/dashboard') ?>" class="hover:text-white">Dashboard</a>
            <i class="fa-solid fa-chevron-right text-xs mx-2"></i>
            <span class="text-zinc-300 font-medium">Movies</span>
        </nav>
    </div>
    <?php if (can('movies.create')): ?>
    <div class="flex gap-2">
        <a href="<?= base_url('admin/genres') ?>"
           class="inline-flex items-center gap-2 bg-zinc-800 hover:bg-zinc-700 border border-zinc-700 text-zinc-300 text-sm font-medium px-4 py-2 rounded-lg transition-colors">
            <i class="fa-solid fa-tags"></i> Genres
        </a>
        <a href="<?= base_url('admin/movies/create') ?>"
           class="inline-flex items-center gap-2 bg-primary hover:bg-red-700 text-white text-sm font-medium px-4 py-2 rounded-lg shadow shadow-primary/30 transition-all">
            <i class="fa-solid fa-plus"></i> Add Movie
        </a>
    </div>
    <?php endif; ?>
</div>

<?= $this->include('components/alert') ?>

<!-- Filters -->
<form method="GET" action="" class="flex flex-col sm:flex-row gap-3 mb-6">
    <div class="flex-1 relative">
        <i class="fa-solid fa-search absolute left-3 top-1/2 -translate-y-1/2 text-zinc-500"></i>
        <input type="text" name="search" value="<?= esc($filters['search'] ?? '') ?>"
               placeholder="Search by title..."
               class="w-full pl-9 pr-4 py-2 bg-zinc-900 border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary placeholder-zinc-500 transition-colors">
    </div>
    <select name="status" class="bg-zinc-900 border border-zinc-700 text-sm text-zinc-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-1 focus:ring-primary transition-colors">
        <option value="">All Statuses</option>
        <option value="now_playing" <?= ($filters['status'] ?? '') === 'now_playing' ? 'selected' : '' ?>>Now Playing</option>
        <option value="coming_soon" <?= ($filters['status'] ?? '') === 'coming_soon' ? 'selected' : '' ?>>Coming Soon</option>
        <option value="archived"    <?= ($filters['status'] ?? '') === 'archived'    ? 'selected' : '' ?>>Archived</option>
    </select>
    <select name="genre_id" class="bg-zinc-900 border border-zinc-700 text-sm text-zinc-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-1 focus:ring-primary transition-colors">
        <option value="">All Genres</option>
        <?php foreach ($genres as $g): ?>
        <option value="<?= $g->id ?>" <?= ($filters['genre_id'] ?? '') == $g->id ? 'selected' : '' ?>><?= esc($g->name) ?></option>
        <?php endforeach; ?>
    </select>
    <button type="submit" class="bg-zinc-700 hover:bg-zinc-600 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors">
        <i class="fa-solid fa-filter mr-1"></i> Filter
    </button>
    <a href="<?= base_url('admin/movies') ?>" class="bg-zinc-900 border border-zinc-700 hover:bg-zinc-800 text-zinc-400 text-sm px-4 py-2 rounded-lg transition-colors text-center">Reset</a>
</form>

<!-- Movie Grid -->
<?php if (empty($movies)): ?>
<div class="flex flex-col items-center justify-center py-24 text-zinc-500 bg-card border border-zinc-800 rounded-xl">
    <i class="fa-solid fa-film text-5xl mb-4 opacity-20"></i>
    <p class="text-lg font-medium">No movies found</p>
    <p class="text-sm mt-1">Try adjusting your search or filters</p>
</div>
<?php else: ?>
<div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-4">
    <?php foreach ($movies as $movie): ?>
    <?php $s = $statusMap[$movie->status] ?? ['label' => $movie->status, 'class' => 'bg-zinc-500/10 text-zinc-400 border-zinc-500/20']; ?>
    <div class="bg-card border border-zinc-800 rounded-xl overflow-hidden hover:border-zinc-600 hover:shadow-lg hover:shadow-black/30 transition-all group">
        <!-- Poster -->
        <div class="relative aspect-[2/3] overflow-hidden bg-zinc-900">
            <?php if ($movie->poster_url): ?>
                <img src="<?= esc($movie->poster_url) ?>" alt="<?= esc($movie->title) ?>"
                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
            <?php else: ?>
                <div class="w-full h-full flex items-center justify-center text-zinc-700">
                    <i class="fa-solid fa-film text-4xl"></i>
                </div>
            <?php endif; ?>
            <!-- Status Badge -->
            <div class="absolute top-2 left-2">
                <span class="text-xs font-medium px-2 py-0.5 rounded-full border <?= $s['class'] ?>">
                    <?= $s['label'] ?>
                </span>
            </div>
            <!-- Hover Overlay -->
            <div class="absolute inset-0 bg-black/70 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-3">
                <a href="<?= base_url('admin/movies/show/'.$movie->id) ?>"
                   class="w-9 h-9 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center text-white transition-colors" title="View">
                    <i class="fa-solid fa-eye text-sm"></i>
                </a>
                <?php if (can('movies.edit')): ?>
                <a href="<?= base_url('admin/movies/edit/'.$movie->id) ?>"
                   class="w-9 h-9 rounded-full bg-blue-500/20 hover:bg-blue-500/40 flex items-center justify-center text-blue-300 transition-colors" title="Edit">
                    <i class="fa-solid fa-pen text-sm"></i>
                </a>
                <?php endif; ?>
                <?php if (can('movies.delete')): ?>
                <a href="<?= base_url('admin/movies/delete/'.$movie->id) ?>"
                   onclick="return confirm('Delete this movie?')"
                   class="w-9 h-9 rounded-full bg-red-500/20 hover:bg-red-500/40 flex items-center justify-center text-red-300 transition-colors" title="Delete">
                    <i class="fa-solid fa-trash text-sm"></i>
                </a>
                <?php endif; ?>
            </div>
        </div>
        <!-- Info -->
        <div class="p-3">
            <p class="text-sm font-medium text-white truncate" title="<?= esc($movie->title) ?>"><?= esc($movie->title) ?></p>
            <p class="text-xs text-zinc-500 mt-0.5"><?= $movie->duration ?> min</p>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<!-- Pagination -->
<?php if (isset($pager)): ?>
<div class="mt-6">
    <?= $pager->links('default', 'pagination') ?>
</div>
<?php endif; ?>

<?= $this->endSection() ?>
