<?= $this->extend('layouts/owner') ?>
<?= $this->section('content') ?>

<?php $isEdit = $cinema !== null; ?>

<?php $this->section('header_actions') ?>
    <a href="<?= base_url('owner/dashboard') ?>"
       class="inline-flex items-center gap-2 bg-card hover:bg-card border border-zinc-700 text-zinc-500 text-sm font-medium px-4 py-2 rounded-lg transition-colors">
        <i class="fa-solid fa-arrow-left"></i> Back to Dashboard
    </a>
<?php $this->endSection() ?>

<form action="<?= base_url('owner/cinema/update') ?>" method="POST">
    <?= csrf_field() ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Left Column: Main Info -->
        <div class="lg:col-span-2 space-y-6">

            <div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-xl p-6">
                <h2 class="text-base font-semibold text-white mb-5 pb-4 border-b border-zinc-800">Cinema Information</h2>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-zinc-500 mb-1.5">Cinema Name <span class="text-primary">*</span></label>
                        <input type="text" name="name" value="<?= old('name', $cinema?->name ?? '') ?>"
                               required placeholder="e.g. Cinema Express XXI"
                               class="w-full px-3 py-2.5 bg-card border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary placeholder-zinc-500 transition-colors">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-zinc-500 mb-1.5">City <span class="text-primary">*</span></label>
                        <input type="text" name="city" value="<?= old('city', $cinema?->city ?? '') ?>"
                               required placeholder="e.g. Jakarta"
                               class="w-full px-3 py-2.5 bg-card border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary placeholder-zinc-500 transition-colors">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-zinc-500 mb-1.5">Address <span class="text-primary">*</span></label>
                        <textarea name="address" rows="3" required
                                  placeholder="Full address of the cinema..."
                                  class="w-full px-3 py-2.5 bg-card border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary placeholder-zinc-500 transition-colors resize-none"><?= old('address', $cinema?->address ?? '') ?></textarea>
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
                <?= $isEdit ? 'Save Changes' : 'Create Cinema' ?>
            </button>

        </div>
    </div>
</form>

<?= $this->endSection() ?>
