<?= $this->extend('layouts/owner') ?>
<?= $this->section('content') ?>

<?php $this->section('header_actions') ?>
    <a href="<?= base_url('owner/movies') ?>"
       class="inline-flex items-center gap-2 bg-card hover:bg-card border border-zinc-700 text-zinc-500 text-sm font-medium px-4 py-2 rounded-lg transition-colors">
        <i class="fa-solid fa-arrow-left"></i> Back to Movies
    </a>
<?php $this->endSection() ?>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">

    <!-- Genre List -->
    <div class="md:col-span-2 bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-xl overflow-hidden">
        <div class="px-6 py-4 border-b border-zinc-800 flex items-center justify-between">
            <h2 class="font-semibold text-white">All Genres</h2>
            <span class="text-xs text-zinc-600"><?= count($genres) ?> total</span>
        </div>
        <?php if (empty($genres)): ?>
        <div class="py-16 text-center text-zinc-600">
            <i class="fa-solid fa-tags text-4xl mb-3 block opacity-20"></i>
            No genres yet. Add one using the form.
        </div>
        <?php else: ?>
        <div class="divide-y divide-zinc-800">
            <?php foreach ($genres as $genre): ?>
            <div class="flex items-center justify-between px-6 py-3.5 hover:bg-card/40 transition-colors">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-primary/10 flex items-center justify-center">
                        <i class="fa-solid fa-tag text-primary text-xs"></i>
                    </div>
                    <span class="text-sm font-medium text-white"><?= esc($genre->name) ?></span>
                </div>
                <?php if (can('movies.delete')): ?>
                <a href="<?= base_url('owner/genres/delete/'.$genre->id) ?>"
                   onclick="return confirm('Delete genre: <?= esc($genre->name) ?>?')"
                   class="p-1.5 rounded-lg text-zinc-600 hover:text-red-400 hover:bg-red-500/10 transition-colors">
                    <i class="fa-solid fa-trash text-xs"></i>
                </a>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>

    <!-- Add Genre Form -->
    <div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-xl p-6">
        <h2 class="font-semibold text-white mb-5 pb-4 border-b border-zinc-800">Add Genre</h2>
        <form action="<?= base_url('owner/genres/store') ?>" method="POST" class="space-y-4">
            <?= csrf_field() ?>
            <div>
                <label class="block text-sm font-medium text-zinc-500 mb-1.5">Genre Name <span class="text-primary">*</span></label>
                <input type="text" name="name" value="<?= old('name') ?>"
                       required placeholder="e.g. Sci-Fi"
                       class="w-full px-3 py-2.5 bg-card border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary placeholder-zinc-500 transition-colors">
            </div>
            <button type="submit"
                    class="w-full inline-flex items-center justify-center gap-2 bg-primary hover:bg-red-700 text-white font-medium px-4 py-2.5 rounded-lg shadow shadow-primary/30 transition-all text-sm">
                <i class="fa-solid fa-plus"></i> Add Genre
            </button>
        </form>
    </div>

</div>

<?= $this->endSection() ?>
