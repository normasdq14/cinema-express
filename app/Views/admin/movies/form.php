<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<?php $isEdit = $movie !== null; ?>



<form action="<?= $isEdit ? base_url('admin/movies/update/'.$movie->id) : base_url('admin/movies/store') ?>"
      method="POST" enctype="multipart/form-data">
    <?= csrf_field() ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Left Column: Main Info -->
        <div class="lg:col-span-2 space-y-6">

            <div class="bg-card border border-zinc-800 rounded-xl p-6">
                <h2 class="text-base font-semibold text-white mb-5 pb-4 border-b border-zinc-800">Movie Information</h2>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-zinc-400 mb-1.5">Title <span class="text-primary">*</span></label>
                        <input type="text" name="title" value="<?= old('title', $movie?->title ?? '') ?>"
                               required placeholder="Enter movie title"
                               class="w-full px-3 py-2.5 bg-card border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary placeholder-zinc-500 transition-colors">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-zinc-400 mb-1.5">Synopsis / Description</label>
                        <textarea name="description" rows="5"
                                  placeholder="Brief overview of the movie..."
                                  class="w-full px-3 py-2.5 bg-card border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary placeholder-zinc-500 transition-colors resize-none"><?= old('description', $movie?->description ?? '') ?></textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-zinc-400 mb-1.5">Duration (minutes) <span class="text-primary">*</span></label>
                            <input type="number" name="duration" value="<?= old('duration', $movie?->duration ?? '') ?>"
                                   required min="1" placeholder="e.g. 120"
                                   class="w-full px-3 py-2.5 bg-card border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary placeholder-zinc-500 transition-colors">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-zinc-400 mb-1.5">Rating</label>
                            <input type="text" name="rating" value="<?= old('rating', $movie?->rating ?? '') ?>"
                                   placeholder="e.g. PG-13 / 17+"
                                   class="w-full px-3 py-2.5 bg-card border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary placeholder-zinc-500 transition-colors">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-zinc-400 mb-1.5">Trailer URL (YouTube Embed)</label>
                        <input type="url" name="trailer_url" value="<?= old('trailer_url', $movie?->trailer_url ?? '') ?>"
                               placeholder="https://www.youtube.com/embed/..."
                               class="w-full px-3 py-2.5 bg-card border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary placeholder-zinc-500 transition-colors">
                    </div>
                </div>
            </div>

            <!-- Genres -->
            <div class="bg-card border border-zinc-800 rounded-xl p-6">
                <h2 class="text-base font-semibold text-white mb-5 pb-4 border-b border-zinc-800">Genres</h2>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                    <?php foreach ($genres as $genre): ?>
                    <label class="flex items-center gap-2.5 cursor-pointer group">
                        <div class="relative shrink-0">
                            <input type="checkbox" name="genres[]" value="<?= $genre->id ?>"
                                   class="sr-only peer"
                                   <?= in_array($genre->id, $movie?->genre_ids ?? []) ? 'checked' : '' ?>>
                            <div class="w-5 h-5 rounded border border-zinc-600 peer-checked:bg-primary peer-checked:border-primary flex items-center justify-center transition-all">
                                <i class="fa-solid fa-check text-white text-xs opacity-0 peer-checked:opacity-100"></i>
                            </div>
                        </div>
                        <span class="text-sm text-zinc-500 group-hover:text-white transition-colors"><?= esc($genre->name) ?></span>
                    </label>
                    <?php endforeach; ?>
                </div>
                <?php if (empty($genres)): ?>
                <p class="text-zinc-600 text-sm">No genres found. <a href="<?= base_url('admin/genres') ?>" class="text-primary hover:underline">Add genres</a> first.</p>
                <?php endif; ?>
            </div>

        </div>

        <!-- Right Column -->
        <div class="space-y-6">

            <!-- Status -->
            <div class="bg-card border border-zinc-800 rounded-xl p-6">
                <h2 class="text-base font-semibold text-white mb-5 pb-4 border-b border-zinc-800">Settings</h2>
                <div>
                    <label class="block text-sm font-medium text-zinc-400 mb-1.5">Status <span class="text-primary">*</span></label>
                    <select name="status"
                            class="w-full px-3 py-2.5 bg-card border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary transition-colors">
                        <option value="now_playing" <?= old('status', $movie?->status) === 'now_playing' ? 'selected' : '' ?>>🟢 Now Playing</option>
                        <option value="coming_soon" <?= old('status', $movie?->status) === 'coming_soon' ? 'selected' : '' ?>>🟡 Coming Soon</option>
                        <option value="archived"    <?= old('status', $movie?->status) === 'archived'    ? 'selected' : '' ?>>⚫ Archived</option>
                    </select>
                </div>
            </div>

            <!-- Poster Upload -->
            <div class="bg-card border border-zinc-800 rounded-xl p-6">
                <h2 class="text-base font-semibold text-white mb-5 pb-4 border-b border-zinc-800">Movie Poster</h2>

                <?php if ($isEdit && $movie->poster_url): ?>
                    <?php 
                        $posterSrc = '';
                        if (filter_var($movie->poster_url, FILTER_VALIDATE_URL)) {
                            $posterSrc = $movie->poster_url;
                        } else {
                            $posterSrc = base_url('uploads/posters/' . $movie->poster_url);
                        }
                    ?>
                    <div class="mb-4 rounded-lg overflow-hidden border border-zinc-700">
                        <img src="<?= esc($posterSrc) ?>" alt="Current Poster" class="w-full object-cover max-h-56">
                    </div>
                <p class="text-xs text-zinc-600 mb-3">Upload a new image to replace the current poster.</p>
                <?php endif; ?>

                <div id="poster-drop-zone"
                     class="border-2 border-dashed border-zinc-700 rounded-xl p-6 text-center cursor-pointer hover:border-primary transition-colors">
                    <i class="fa-solid fa-cloud-arrow-up text-3xl text-zinc-600 mb-2"></i>
                    <p class="text-sm text-zinc-500">Drop your poster here or <span class="text-primary">browse</span></p>
                    <p class="text-xs text-zinc-600 mt-1">JPG, PNG, WEBP — Max 5 MB</p>
                    <input type="file" name="poster" id="poster-input" accept="image/*" class="hidden">
                </div>
                <div id="poster-preview" class="mt-3 hidden">
                    <img id="poster-preview-img" src="" alt="Preview" class="w-full rounded-lg border border-zinc-700 object-cover max-h-56">
                </div>
            </div>

            <!-- Save -->
            <button type="submit"
                    class="w-full inline-flex items-center justify-center gap-2 bg-primary hover:bg-red-700 text-white font-medium px-4 py-3 rounded-xl shadow shadow-primary/30 transition-all">
                <i class="fa-solid fa-floppy-disk"></i>
                <?= $isEdit ? 'Save Changes' : 'Create Movie' ?>
            </button>

        </div>
    </div>
</form>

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
    // Poster preview
    const dropZone   = document.getElementById('poster-drop-zone');
    const fileInput  = document.getElementById('poster-input');
    const preview    = document.getElementById('poster-preview');
    const previewImg = document.getElementById('poster-preview-img');

    dropZone.addEventListener('click', () => fileInput.click());

    fileInput.addEventListener('change', function () {
        if (this.files && this.files[0]) {
            const reader = new FileReader();
            reader.onload = (e) => {
                previewImg.src = e.target.result;
                preview.classList.remove('hidden');
            };
            reader.readAsDataURL(this.files[0]);
        }
    });

    // Drag & Drop
    dropZone.addEventListener('dragover', (e) => { e.preventDefault(); dropZone.classList.add('border-primary'); });
    dropZone.addEventListener('dragleave', () => dropZone.classList.remove('border-primary'));
    dropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropZone.classList.remove('border-primary');
        fileInput.files = e.dataTransfer.files;
        fileInput.dispatchEvent(new Event('change'));
    });

    // TMDB Import Script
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
                
                // Show toast or redirect
                setTimeout(() => {
                    window.location.href = '<?= base_url("admin/movies") ?>';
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
