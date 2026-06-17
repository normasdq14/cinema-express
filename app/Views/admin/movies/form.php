<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<?php $isEdit = $movie !== null; ?>

<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-white"><?= $isEdit ? 'Edit Movie' : 'Add New Movie' ?></h1>
        <nav class="text-sm text-zinc-500 mt-1">
            <i class="fa-solid fa-house mr-1"></i>
            <a href="<?= base_url('admin/dashboard') ?>" class="hover:text-white">Dashboard</a>
            <i class="fa-solid fa-chevron-right text-xs mx-2"></i>
            <a href="<?= base_url('admin/movies') ?>" class="hover:text-white">Movies</a>
            <i class="fa-solid fa-chevron-right text-xs mx-2"></i>
            <span class="text-zinc-300 font-medium"><?= $isEdit ? 'Edit' : 'Add New' ?></span>
        </nav>
    </div>
    <a href="<?= base_url('admin/movies') ?>"
       class="inline-flex items-center gap-2 bg-zinc-800 hover:bg-zinc-700 border border-zinc-700 text-zinc-300 text-sm font-medium px-4 py-2 rounded-lg transition-colors">
        <i class="fa-solid fa-arrow-left"></i> Back
    </a>
</div>

<?= $this->include('components/alert') ?>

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
                        <label class="block text-sm font-medium text-zinc-300 mb-1.5">Title <span class="text-primary">*</span></label>
                        <input type="text" name="title" value="<?= old('title', $movie?->title ?? '') ?>"
                               required placeholder="Enter movie title"
                               class="w-full px-3 py-2.5 bg-zinc-900 border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary placeholder-zinc-500 transition-colors">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-zinc-300 mb-1.5">Synopsis / Description</label>
                        <textarea name="description" rows="5"
                                  placeholder="Brief overview of the movie..."
                                  class="w-full px-3 py-2.5 bg-zinc-900 border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary placeholder-zinc-500 transition-colors resize-none"><?= old('description', $movie?->description ?? '') ?></textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-zinc-300 mb-1.5">Duration (minutes) <span class="text-primary">*</span></label>
                            <input type="number" name="duration" value="<?= old('duration', $movie?->duration ?? '') ?>"
                                   required min="1" placeholder="e.g. 120"
                                   class="w-full px-3 py-2.5 bg-zinc-900 border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary placeholder-zinc-500 transition-colors">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-zinc-300 mb-1.5">Rating</label>
                            <input type="text" name="rating" value="<?= old('rating', $movie?->rating ?? '') ?>"
                                   placeholder="e.g. PG-13 / 17+"
                                   class="w-full px-3 py-2.5 bg-zinc-900 border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary placeholder-zinc-500 transition-colors">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-zinc-300 mb-1.5">Trailer URL (YouTube Embed)</label>
                        <input type="url" name="trailer_url" value="<?= old('trailer_url', $movie?->trailer_url ?? '') ?>"
                               placeholder="https://www.youtube.com/embed/..."
                               class="w-full px-3 py-2.5 bg-zinc-900 border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary placeholder-zinc-500 transition-colors">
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
                        <span class="text-sm text-zinc-400 group-hover:text-white transition-colors"><?= esc($genre->name) ?></span>
                    </label>
                    <?php endforeach; ?>
                </div>
                <?php if (empty($genres)): ?>
                <p class="text-zinc-500 text-sm">No genres found. <a href="<?= base_url('admin/genres') ?>" class="text-primary hover:underline">Add genres</a> first.</p>
                <?php endif; ?>
            </div>

        </div>

        <!-- Right Column -->
        <div class="space-y-6">

            <!-- Status -->
            <div class="bg-card border border-zinc-800 rounded-xl p-6">
                <h2 class="text-base font-semibold text-white mb-5 pb-4 border-b border-zinc-800">Settings</h2>
                <div>
                    <label class="block text-sm font-medium text-zinc-300 mb-1.5">Status <span class="text-primary">*</span></label>
                    <select name="status"
                            class="w-full px-3 py-2.5 bg-zinc-900 border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary transition-colors">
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
                <div class="mb-4 rounded-lg overflow-hidden border border-zinc-700">
                    <img src="<?= esc($movie->poster_url) ?>" alt="Current Poster" class="w-full object-cover max-h-56">
                </div>
                <p class="text-xs text-zinc-500 mb-3">Upload a new image to replace the current poster.</p>
                <?php endif; ?>

                <div id="poster-drop-zone"
                     class="border-2 border-dashed border-zinc-700 rounded-xl p-6 text-center cursor-pointer hover:border-primary transition-colors">
                    <i class="fa-solid fa-cloud-arrow-up text-3xl text-zinc-500 mb-2"></i>
                    <p class="text-sm text-zinc-400">Drop your poster here or <span class="text-primary">browse</span></p>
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
</script>
<?= $this->endSection() ?>
