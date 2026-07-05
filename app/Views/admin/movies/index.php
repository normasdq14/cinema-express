<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<?php
$statusMap = [
    'now_playing'  => ['label' => 'Now Playing',  'class' => 'bg-green-500/10 text-green-400 border-green-500/20'],
    'coming_soon'  => ['label' => 'Coming Soon',  'class' => 'bg-yellow-500/10 text-yellow-400 border-yellow-500/20'],
    'archived'     => ['label' => 'Archived',     'class' => 'bg-zinc-500/10 text-zinc-500 border-zinc-500/20'],
];
?>

<!-- Filters -->
<form method="GET" action="" class="flex flex-col sm:flex-row gap-3 mb-6">
    <div class="flex-1 relative">
        <i class="fa-solid fa-search absolute left-3 top-1/2 -translate-y-1/2 text-zinc-600"></i>
        <input type="text" name="search" value="<?= esc($filters['search'] ?? '') ?>"
               placeholder="Search by title..."
               class="w-full pl-9 pr-4 py-2 bg-card border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary placeholder-zinc-500 transition-colors">
    </div>
    <select name="status" class="bg-card border border-zinc-700 text-sm text-zinc-400 rounded-lg px-3 py-2 focus:outline-none focus:ring-1 focus:ring-primary transition-colors">
        <option value="">All Statuses</option>
        <option value="now_playing" <?= ($filters['status'] ?? '') === 'now_playing' ? 'selected' : '' ?>>Now Playing</option>
        <option value="coming_soon" <?= ($filters['status'] ?? '') === 'coming_soon' ? 'selected' : '' ?>>Coming Soon</option>
        <option value="archived"    <?= ($filters['status'] ?? '') === 'archived'    ? 'selected' : '' ?>>Archived</option>
    </select>
    <select name="genre_id" class="bg-card border border-zinc-700 text-sm text-zinc-400 rounded-lg px-3 py-2 focus:outline-none focus:ring-1 focus:ring-primary transition-colors">
        <option value="">All Genres</option>
        <?php foreach ($genres as $g): ?>
        <option value="<?= $g->id ?>" <?= ($filters['genre_id'] ?? '') == $g->id ? 'selected' : '' ?>><?= esc($g->name) ?></option>
        <?php endforeach; ?>
    </select>
    <button type="submit" class="bg-zinc-700 hover:bg-zinc-600 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors">
        <i class="fa-solid fa-filter mr-1"></i> Filter
    </button>
    <a href="<?= base_url('admin/movies') ?>" class="bg-card border border-zinc-700 hover:bg-card text-zinc-500 text-sm px-4 py-2 rounded-lg transition-colors text-center">Reset</a>
</form>

<!-- Movie Grid -->
<?php if (empty($movies)): ?>
<div class="flex flex-col items-center justify-center py-24 text-zinc-600 bg-card border border-zinc-800 rounded-xl">
    <i class="fa-solid fa-film text-5xl mb-4 opacity-20"></i>
    <p class="text-lg font-medium">No movies found</p>
    <p class="text-sm mt-1">Try adjusting your search or filters</p>
</div>
<?php else: ?>
<div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-4">
    <?php foreach ($movies as $movie): ?>
    <?php $s = $statusMap[$movie->status] ?? ['label' => $movie->status, 'class' => 'bg-zinc-500/10 text-zinc-500 border-zinc-500/20']; ?>
    <div class="bg-card border border-zinc-800 rounded-xl overflow-hidden hover:border-zinc-600 hover:shadow-lg hover:shadow-black/30 transition-all group">
        <!-- Poster -->
        <div class="relative aspect-[2/3] overflow-hidden bg-card">
            <?php 
                $posterSrc = '';
                if ($movie->poster_url) {
                    if (filter_var($movie->poster_url, FILTER_VALIDATE_URL)) {
                        $posterSrc = $movie->poster_url;
                    } else {
                        $posterSrc = base_url('uploads/posters/' . $movie->poster_url);
                    }
                }
            ?>
            <?php if ($posterSrc): ?>
                <img src="<?= esc($posterSrc) ?>" alt="<?= esc($movie->title) ?>"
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
                   class="w-9 h-9 rounded-full bg-card/10 hover:bg-card/20 flex items-center justify-center text-white transition-colors" title="View">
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
            <p class="text-xs text-zinc-600 mt-0.5"><?= $movie->duration ?> min</p>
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

<!-- TMDB Import Modal -->
<div id="tmdbModal" class="fixed inset-0 z-50 hidden bg-black/80 backdrop-blur-sm flex items-center justify-center">
    <div class="bg-card border border-zinc-800 rounded-2xl w-full max-w-3xl max-h-[90vh] flex flex-col overflow-hidden shadow-2xl">
        <div class="p-6 border-b border-zinc-800 flex justify-between items-center">
            <h3 class="text-xl font-bold text-white"><i class="fa-solid fa-cloud-arrow-down text-blue-500 mr-2"></i> Import from TMDB</h3>
            <button type="button" onclick="closeTmdbModal()" class="text-zinc-400 hover:text-white transition-colors">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
        </div>
        <div class="p-6 overflow-y-auto flex-1">
            <div class="flex gap-3 mb-6">
                <input type="text" id="tmdbSearchInput" placeholder="Enter movie title (e.g. Inception)..." class="flex-1 px-4 py-2.5 bg-zinc-900 border border-zinc-700 text-white rounded-lg focus:outline-none focus:border-blue-500" onkeypress="if(event.key === 'Enter') searchTmdb()">
                <button type="button" onclick="searchTmdb()" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-lg font-medium transition-colors">
                    <i class="fa-solid fa-search mr-2"></i> Search
                </button>
            </div>
            
            <div id="tmdbLoading" class="hidden text-center py-12">
                <i class="fa-solid fa-spinner fa-spin text-3xl text-blue-500 mb-3"></i>
                <p class="text-zinc-400">Searching TMDB...</p>
            </div>
            
            <div id="tmdbResults" class="space-y-4">
                <!-- Results will be injected here -->
                <div class="text-center py-12 text-zinc-600">
                    <i class="fa-solid fa-film text-4xl mb-3 opacity-30"></i>
                    <p>Search for a movie to import</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    function openTmdbModal() {
        $('#tmdbModal').removeClass('hidden');
        $('#tmdbSearchInput').focus();
    }
    
    function closeTmdbModal() {
        $('#tmdbModal').addClass('hidden');
    }
    
    function searchTmdb() {
        const query = $('#tmdbSearchInput').val().trim();
        if (!query) return;
        
        $('#tmdbResults').addClass('hidden');
        $('#tmdbLoading').removeClass('hidden');
        
        $.get('<?= base_url("admin/movies/search-tmdb") ?>', { query: query }, function(response) {
            $('#tmdbLoading').addClass('hidden');
            $('#tmdbResults').removeClass('hidden').empty();
            
            if (response.error) {
                $('#tmdbResults').html(`<div class="p-4 bg-red-500/10 border border-red-500/20 text-red-400 rounded-lg text-center">${response.error}</div>`);
                return;
            }
            
            if (!response.results || response.results.length === 0) {
                $('#tmdbResults').html(`<div class="text-center py-8 text-zinc-500">No movies found for "${query}"</div>`);
                return;
            }
            
            response.results.forEach(movie => {
                const year = movie.release_date ? movie.release_date.substring(0, 4) : 'N/A';
                const poster = movie.poster_path ? `https://image.tmdb.org/t/p/w92${movie.poster_path}` : 'https://placehold.co/92x138/18181b/ffffff?text=No+Image';
                const overview = movie.overview ? movie.overview.substring(0, 150) + '...' : 'No description available.';
                
                const html = `
                    <div class="flex gap-4 p-4 bg-zinc-900 border border-zinc-800 rounded-xl hover:border-zinc-700 transition-colors items-center">
                        <img src="${poster}" alt="${movie.title}" class="w-16 h-24 object-cover rounded-lg shrink-0">
                        <div class="flex-1 min-w-0">
                            <h4 class="text-white font-bold truncate text-lg">${movie.title} <span class="text-zinc-500 font-normal text-sm">(${year})</span></h4>
                            <p class="text-sm text-zinc-400 mt-1 line-clamp-2">${overview}</p>
                        </div>
                        <div class="shrink-0">
                            <button type="button" onclick="importMovie(${movie.id}, this)" class="bg-card hover:bg-zinc-700 border border-zinc-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors flex items-center gap-2">
                                <i class="fa-solid fa-download"></i> Import
                            </button>
                        </div>
                    </div>
                `;
                $('#tmdbResults').append(html);
            });
        }).fail(function() {
            $('#tmdbLoading').addClass('hidden');
            $('#tmdbResults').removeClass('hidden').html(`<div class="p-4 bg-red-500/10 border border-red-500/20 text-red-400 rounded-lg text-center">Failed to communicate with the server.</div>`);
        });
    }
    
    function importMovie(tmdbId, btnEl) {
        const $btn = $(btnEl);
        const originalHtml = $btn.html();
        
        $btn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin"></i> Importing...');
        
        $.post('<?= base_url("admin/movies/import-tmdb") ?>', {
            <?= csrf_token() ?>: '<?= csrf_hash() ?>',
            tmdb_id: tmdbId
        }, function(response) {
            if (response.success) {
                $btn.html('<i class="fa-solid fa-check text-green-500"></i> Imported');
                $btn.removeClass('bg-card border-zinc-700 hover:bg-zinc-700').addClass('bg-green-500/10 border-green-500/30 text-green-400');
                
                // Show toast or reload page
                setTimeout(() => {
                    window.location.reload();
                }, 1000);
            } else {
                alert('Error importing movie: ' + (response.error || 'Unknown error'));
                $btn.prop('disabled', false).html(originalHtml);
            }
        }).fail(function() {
            alert('Failed to communicate with the server.');
            $btn.prop('disabled', false).html(originalHtml);
        });
    }
</script>
<?= $this->endSection() ?>
