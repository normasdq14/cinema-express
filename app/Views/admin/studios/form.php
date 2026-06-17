<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<?php $isEdit = $studio !== null; ?>

<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-white"><?= $isEdit ? 'Edit Studio' : 'Add New Studio' ?></h1>
        <nav class="text-sm text-zinc-500 mt-1">
            <i class="fa-solid fa-house mr-1"></i>
            <a href="<?= base_url('admin/dashboard') ?>" class="hover:text-white">Dashboard</a>
            <i class="fa-solid fa-chevron-right text-xs mx-2"></i>
            <a href="<?= base_url('admin/studios') ?>" class="hover:text-white">Studios</a>
            <i class="fa-solid fa-chevron-right text-xs mx-2"></i>
            <span class="text-zinc-300 font-medium"><?= $isEdit ? 'Edit' : 'Add New' ?></span>
        </nav>
    </div>
    <a href="<?= base_url('admin/studios') ?>"
       class="inline-flex items-center gap-2 bg-zinc-800 hover:bg-zinc-700 border border-zinc-700 text-zinc-300 text-sm font-medium px-4 py-2 rounded-lg transition-colors">
        <i class="fa-solid fa-arrow-left"></i> Back
    </a>
</div>

<?= $this->include('components/alert') ?>

<form action="<?= $isEdit ? base_url('admin/studios/update/'.$studio->id) : base_url('admin/studios/store') ?>" method="POST">
    <?= csrf_field() ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Left Column: Main Info -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-card border border-zinc-800 rounded-xl p-6">
                <h2 class="text-base font-semibold text-white mb-5 pb-4 border-b border-zinc-800">Studio Information</h2>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-zinc-300 mb-1.5">Select Cinema <span class="text-primary">*</span></label>
                        <select name="cinema_id" required class="w-full px-3 py-2.5 bg-zinc-900 border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary transition-colors">
                            <option value="">-- Choose Cinema --</option>
                            <?php foreach ($cinemas as $cinema): ?>
                                <option value="<?= $cinema->id ?>" <?= old('cinema_id', $studio?->cinema_id) == $cinema->id ? 'selected' : '' ?>><?= esc($cinema->name) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-zinc-300 mb-1.5">Studio Name <span class="text-primary">*</span></label>
                        <input type="text" name="name" value="<?= old('name', $studio?->name ?? '') ?>"
                               required placeholder="e.g. Studio 1"
                               class="w-full px-3 py-2.5 bg-zinc-900 border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary placeholder-zinc-500 transition-colors">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-zinc-300 mb-1.5">Type <span class="text-primary">*</span></label>
                            <select name="type" required class="w-full px-3 py-2.5 bg-zinc-900 border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary transition-colors">
                                <option value="standard" <?= old('type', $studio?->type) === 'standard' ? 'selected' : '' ?>>Standard</option>
                                <option value="imax"     <?= old('type', $studio?->type) === 'imax' ? 'selected' : '' ?>>IMAX</option>
                                <option value="premiere" <?= old('type', $studio?->type) === 'premiere' ? 'selected' : '' ?>>Premiere</option>
                                <option value="4dx"      <?= old('type', $studio?->type) === '4dx' ? 'selected' : '' ?>>4DX</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-zinc-300 mb-1.5">Capacity (Seats) <span class="text-primary">*</span></label>
                            <input type="number" name="capacity" value="<?= old('capacity', $studio?->capacity ?? '') ?>"
                                   required min="1" placeholder="e.g. 50"
                                   class="w-full px-3 py-2.5 bg-zinc-900 border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary placeholder-zinc-500 transition-colors">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column -->
        <div class="space-y-6">

            <!-- Save -->
            <button type="submit"
                    class="w-full inline-flex items-center justify-center gap-2 bg-primary hover:bg-red-700 text-white font-medium px-4 py-3 rounded-xl shadow shadow-primary/30 transition-all">
                <i class="fa-solid fa-floppy-disk"></i>
                <?= $isEdit ? 'Save Changes' : 'Create Studio' ?>
            </button>

        </div>
    </div>
</form>

<?= $this->endSection() ?>
