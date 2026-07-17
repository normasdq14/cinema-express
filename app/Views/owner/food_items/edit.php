<?= $this->extend('layouts/owner') ?>
<?= $this->section('content') ?>

<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-white">Edit Food Item</h1>
        <nav class="text-sm text-zinc-600 mt-1">
            <i class="fa-solid fa-house mr-1"></i>
            <a href="<?= base_url('owner/dashboard') ?>" class="hover:text-white">Dashboard</a>
            <i class="fa-solid fa-chevron-right text-xs mx-2"></i>
            <a href="<?= base_url('owner/food-items') ?>" class="hover:text-white">Food Items</a>
            <i class="fa-solid fa-chevron-right text-xs mx-2"></i>
            <span class="text-zinc-500 font-medium">Edit</span>
        </nav>
    </div>
    <a href="<?= base_url('owner/food-items') ?>"
       class="inline-flex items-center gap-2 bg-card hover:bg-card border border-zinc-700 text-zinc-500 font-medium px-4 py-2 rounded-lg transition-colors">
        <i class="fa-solid fa-arrow-left"></i> Back
    </a>
</div>
<div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-xl overflow-hidden max-w-3xl">
    <div class="px-6 py-4 border-b border-zinc-800">
        <h2 class="font-semibold text-white">Item Information</h2>
    </div>
    
    <form action="<?= base_url('owner/food-items/update/'.$item->id) ?>" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
        <?= csrf_field() ?>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-zinc-500 mb-1.5">Item Name <span class="text-primary">*</span></label>
                <input type="text" name="name" value="<?= old('name', $item->name) ?>" required
                       class="w-full px-4 py-2.5 bg-card border border-zinc-700 text-white rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary placeholder-zinc-500 transition-colors">
            </div>
            <div>
                <label class="block text-sm font-medium text-zinc-500 mb-1.5">Category <span class="text-primary">*</span></label>
                <select name="category_id" required
                        class="w-full px-4 py-2.5 bg-card border border-zinc-700 text-white rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary transition-colors">
                    <option value="">Select Category</option>
                    <?php foreach($categories as $cat): ?>
                        <option value="<?= $cat->id ?>" <?= old('category_id', $item->category_id) == $cat->id ? 'selected' : '' ?>><?= esc($cat->name) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        
        <div>
            <label class="block text-sm font-medium text-zinc-500 mb-1.5">Description</label>
            <textarea name="description" rows="3"
                      class="w-full px-4 py-2.5 bg-card border border-zinc-700 text-white rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary placeholder-zinc-500 transition-colors"><?= old('description', $item->description) ?></textarea>
        </div>

        <div>
            <label for="default_price" class="block text-sm font-medium text-zinc-500 mb-2">Default Price <span class="text-primary">*</span></label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <span class="text-zinc-600 sm:text-sm">Rp</span>
                </div>
                <input type="number" name="default_price" id="default_price" value="<?= old('default_price', $item->default_price) ?>" required class="pl-10 w-full bg-card border <?= session('errors.default_price') ? 'border-red-500' : 'border-zinc-700' ?> rounded-lg px-4 py-2.5 text-white focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors">
            </div>
            <?php if (session('errors.default_price')): ?>
                <p class="mt-1.5 text-sm text-red-500"><?= session('errors.default_price') ?></p>
            <?php endif; ?>
            <p class="mt-1 text-xs text-zinc-600">This price will be used as a template when setting up inventory for each cinema.</p>
        </div>

        <div>
            <label class="block text-sm font-medium text-zinc-500 mb-1.5">Image</label>
            <?php if($item->image): ?>
                <div class="mb-3">
                    <img src="<?= base_url('uploads/food_items/' . $item->image) ?>" class="w-32 rounded border border-zinc-700">
                </div>
            <?php endif; ?>
            <input type="file" name="image" accept="image/*"
                   class="w-full px-4 py-2 bg-card border border-zinc-700 text-zinc-500 text-sm rounded-lg file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-card file:text-white hover:file:bg-card transition-colors">
            <p class="text-xs text-zinc-600 mt-2">Leave empty to keep current image. Recommended size: 400x400px.</p>
        </div>
        
        <div class="flex items-center gap-3">
            <input type="checkbox" name="is_active" id="is_active" value="1" <?= old('is_active', $item->is_active) ? 'checked' : '' ?>
                   class="w-4 h-4 rounded border-zinc-700 bg-card text-primary focus:ring-primary focus:ring-offset-zinc-900">
            <label for="is_active" class="text-sm font-medium text-zinc-500 cursor-pointer">Active</label>
        </div>

        <div class="pt-6 border-t border-zinc-800">
            <button type="submit" class="w-full sm:w-auto inline-flex justify-center items-center gap-2 bg-primary hover:bg-red-700 text-white font-medium px-6 py-2.5 rounded-lg shadow shadow-primary/30 transition-all">
                <i class="fa-solid fa-save"></i> Save Changes
            </button>
        </div>
    </form>
</div>

<?= $this->endSection() ?>
