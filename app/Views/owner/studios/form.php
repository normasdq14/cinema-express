<?= $this->extend('layouts/owner') ?>
<?= $this->section('content') ?>

<?php $isEdit = $studio !== null; ?>

<?php $this->section('header_actions') ?>
    <a href="<?= base_url('owner/studios') ?>"
       class="inline-flex items-center gap-2 bg-card hover:bg-card border border-zinc-700 text-zinc-500 text-sm font-medium px-4 py-2 rounded-lg transition-colors">
        <i class="fa-solid fa-arrow-left"></i> Back
    </a>
<?php $this->endSection() ?>

<form action="<?= $isEdit ? base_url('owner/studios/'.$studio->id) : base_url('owner/studios') ?>" method="POST">
    <?= csrf_field() ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Left Column: Main Info -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-xl p-6">
                <h2 class="text-base font-semibold text-white mb-5 pb-4 border-b border-zinc-800">Studio Information</h2>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-zinc-500 mb-1.5">Select Cinema <span class="text-primary">*</span></label>
                        <select name="cinema_id" required class="w-full px-3 py-2.5 bg-card border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary transition-colors">
                            <option value="">-- Choose Cinema --</option>
                            <?php foreach ($cinemas as $cinema): ?>
                                <option value="<?= $cinema->id ?>" <?= old('cinema_id', $studio?->cinema_id) == $cinema->id ? 'selected' : '' ?>><?= esc($cinema->name) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-zinc-500 mb-1.5">Studio Name <span class="text-primary">*</span></label>
                        <input type="text" name="name" value="<?= old('name', $studio?->name ?? '') ?>"
                               required placeholder="e.g. Studio 1"
                               class="w-full px-3 py-2.5 bg-card border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary placeholder-zinc-500 transition-colors">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-zinc-500 mb-1.5">Type <span class="text-primary">*</span></label>
                            <select name="type" required class="w-full px-3 py-2.5 bg-card border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary transition-colors">
                                <option value="Regular"  <?= old('type', $studio?->type) === 'Regular' ? 'selected' : '' ?>>Standard</option>
                                <option value="IMAX"     <?= old('type', $studio?->type) === 'IMAX' ? 'selected' : '' ?>>IMAX</option>
                                <option value="Premium"  <?= old('type', $studio?->type) === 'Premium' ? 'selected' : '' ?>>Premiere</option>
                                <option value="4DX"      <?= old('type', $studio?->type) === '4DX' ? 'selected' : '' ?>>4DX</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-zinc-500 mb-1.5">Total Rows (Vertical) <span class="text-primary">*</span></label>
                            <input type="number" name="total_rows" value="<?= old('total_rows', $studio?->total_rows ?? '') ?>"
                                   required min="1" max="26" placeholder="e.g. 10 (A-J)"
                                   class="w-full px-3 py-2.5 bg-card border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary placeholder-zinc-500 transition-colors">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-zinc-500 mb-1.5">Total Columns (Horizontal) <span class="text-primary">*</span></label>
                            <input type="number" name="total_columns" value="<?= old('total_columns', $studio?->total_columns ?? '') ?>"
                                   required min="1" placeholder="e.g. 15"
                                   class="w-full px-3 py-2.5 bg-card border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary placeholder-zinc-500 transition-colors">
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
