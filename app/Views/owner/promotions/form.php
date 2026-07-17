<?= $this->extend('layouts/owner') ?>
<?= $this->section('content') ?>

<?php $isEdit = $promotion !== null; ?>

<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-white"><?= $isEdit ? 'Edit Promotion' : 'Add New Promotion' ?></h1>
        <nav class="text-sm text-zinc-600 mt-1">
            <i class="fa-solid fa-house mr-1"></i>
            <a href="<?= base_url('owner/dashboard') ?>" class="hover:text-white">Dashboard</a>
            <i class="fa-solid fa-chevron-right text-xs mx-2"></i>
            <a href="<?= base_url('owner/promotions') ?>" class="hover:text-white">Promotions</a>
            <i class="fa-solid fa-chevron-right text-xs mx-2"></i>
            <span class="text-zinc-500 font-medium"><?= $isEdit ? 'Edit' : 'Add New' ?></span>
        </nav>
    </div>
    <a href="<?= base_url('owner/promotions') ?>"
       class="inline-flex items-center gap-2 bg-card hover:bg-card border border-zinc-700 text-zinc-500 text-sm font-medium px-4 py-2 rounded-lg transition-colors">
        <i class="fa-solid fa-arrow-left"></i> Back
    </a>
</div>
<form action="<?= $isEdit ? base_url('owner/promotions/update/'.$promotion->id) : base_url('owner/promotions/store') ?>" method="POST" enctype="multipart/form-data">
    <?= csrf_field() ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Left Column: Main Info -->
        <div class="lg:col-span-2 space-y-6">

            <div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-xl p-6">
                <h2 class="text-base font-semibold text-white mb-5 pb-4 border-b border-zinc-800">Promotion Info</h2>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-zinc-500 mb-1.5">Promotion Title <span class="text-primary">*</span></label>
                        <input type="text" name="title" value="<?= old('title', $promotion?->title ?? '') ?>"
                               required placeholder="e.g. Flash Sale 50% Weekend"
                               class="w-full px-3 py-2.5 bg-card border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary placeholder-zinc-500 transition-colors">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-zinc-500 mb-1.5">Description</label>
                        <textarea name="description" rows="4"
                                  placeholder="Detail terms and conditions of the promotion..."
                                  class="w-full px-3 py-2.5 bg-card border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary placeholder-zinc-500 transition-colors resize-none"><?= old('description', $promotion?->description ?? '') ?></textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-zinc-500 mb-1.5">Start Date & Time <span class="text-primary">*</span></label>
                            <input type="datetime-local" name="start_date" value="<?= old('start_date', isset($promotion) ? date('Y-m-d\TH:i', strtotime($promotion->start_date)) : '') ?>"
                                   required class="w-full px-3 py-2.5 bg-card border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary transition-colors">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-zinc-500 mb-1.5">End Date & Time <span class="text-primary">*</span></label>
                            <input type="datetime-local" name="end_date" value="<?= old('end_date', isset($promotion) ? date('Y-m-d\TH:i', strtotime($promotion->end_date)) : '') ?>"
                                   required class="w-full px-3 py-2.5 bg-card border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary transition-colors">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Banner Upload -->
            <div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-xl p-6">
                <h2 class="text-base font-semibold text-white mb-5 pb-4 border-b border-zinc-800">Promotion Banner <?= !$isEdit ? '<span class="text-primary">*</span>' : '' ?></h2>
                
                <div class="flex items-center justify-center w-full relative">
                    <label for="image" class="flex flex-col items-center justify-center w-full h-64 border-2 border-zinc-700 border-dashed rounded-xl cursor-pointer bg-card/50 hover:bg-card/50 hover:border-primary/50 transition-all overflow-hidden group">
                        
                        <!-- Preview container -->
                        <div id="image-preview-container" class="absolute inset-0 w-full h-full z-10 <?= ($isEdit && $promotion->banner_url) ? '' : 'hidden' ?>">
                            <img id="image-preview" src="<?= ($isEdit && $promotion->banner_url) ? base_url('uploads/promotions/'.$promotion->banner_url) : '' ?>" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-black/60 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                <span class="text-white font-medium bg-card/80 px-4 py-2 rounded-lg backdrop-blur-sm">
                                    <i class="fa-solid fa-camera mr-2"></i> Change Banner
                                </span>
                            </div>
                        </div>

                        <!-- Default state -->
                        <div class="flex flex-col items-center justify-center pt-5 pb-6 text-zinc-600 <?= ($isEdit && $promotion->banner_url) ? 'hidden' : '' ?>" id="upload-prompt">
                            <i class="fa-solid fa-image text-4xl mb-4 text-zinc-600 group-hover:text-primary transition-colors"></i>
                            <p class="mb-2 text-sm text-zinc-600 font-medium">Click to upload banner</p>
                            <p class="text-xs text-zinc-600">PNG, JPG, WEBP (Max. 2MB)</p>
                            <p class="text-xs text-zinc-600 mt-1">Recommended size: 1200x600px</p>
                        </div>

                        <input id="image" name="image" type="file" class="hidden" accept="image/*" <?= !$isEdit ? 'required' : '' ?> />
                    </label>
                </div>
            </div>

        </div>

        <!-- Right Column -->
        <div class="space-y-6">


            <!-- Save -->
            <button type="submit"
                    class="w-full inline-flex items-center justify-center gap-2 bg-primary hover:bg-red-700 text-white font-medium px-4 py-3 rounded-xl shadow shadow-primary/30 transition-all">
                <i class="fa-solid fa-floppy-disk"></i>
                <?= $isEdit ? 'Save Changes' : 'Create Promotion' ?>
            </button>

        </div>
    </div>
</form>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    $('#image').change(function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                $('#image-preview').attr('src', e.target.result);
                $('#image-preview-container').removeClass('hidden');
                $('#upload-prompt').addClass('hidden');
            }
            reader.readAsDataURL(file);
        }
    });
</script>
<?= $this->endSection() ?>
