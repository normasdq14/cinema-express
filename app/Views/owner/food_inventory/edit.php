<?= $this->extend('layouts/owner') ?>

<?= $this->section('title') ?>
<?= esc($title) ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="flex items-center justify-between mb-6">
    <div class="flex items-center gap-4">
        <a href="<?= base_url('owner/food-inventory/' . $cinema->id) ?>" class="w-10 h-10 rounded-full bg-card flex items-center justify-center text-zinc-600 hover:text-white hover:bg-card transition-colors">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-white tracking-tight"><?= esc($title) ?></h1>
            <p class="text-zinc-600 text-sm mt-1"><?= esc($item->item_name) ?> at <?= esc($cinema->name) ?></p>
        </div>
    </div>
</div>

<div class="bg-card border border-zinc-800 rounded-xl overflow-hidden max-w-2xl">
    <form action="<?= base_url('owner/food-inventory/' . $item->food_item_id . '/update/' . $item->cinema_id) ?>" method="POST" class="p-6">
        <?= csrf_field() ?>

        <div class="space-y-6">
            <!-- Selling Price -->
            <div>
                <label for="selling_price" class="block text-sm font-medium text-zinc-500 mb-2">Selling Price <span class="text-primary">*</span></label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <span class="text-zinc-600 sm:text-sm">Rp</span>
                    </div>
                    <input type="number" name="selling_price" id="selling_price" value="<?= old('selling_price', $item->selling_price) ?>" required class="pl-10 w-full bg-card border <?= session('errors.selling_price') ? 'border-red-500' : 'border-zinc-700' ?> rounded-lg px-4 py-2.5 text-white focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors">
                </div>
                <?php if (session('errors.selling_price')): ?>
                    <p class="mt-1.5 text-sm text-red-500"><?= session('errors.selling_price') ?></p>
                <?php endif; ?>
            </div>

            <!-- Stock -->
            <div>
                <label for="stock" class="block text-sm font-medium text-zinc-500 mb-2">Stock <span class="text-primary">*</span></label>
                <input type="number" name="stock" id="stock" value="<?= old('stock', $item->stock) ?>" required class="w-full bg-card border <?= session('errors.stock') ? 'border-red-500' : 'border-zinc-700' ?> rounded-lg px-4 py-2.5 text-white focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors">
                <?php if (session('errors.stock')): ?>
                    <p class="mt-1.5 text-sm text-red-500"><?= session('errors.stock') ?></p>
                <?php endif; ?>
            </div>

            <!-- Status -->
            <div class="flex items-center gap-3 bg-card/50 p-4 rounded-lg border border-zinc-800">
                <input type="checkbox" name="is_active" id="is_active" value="1" <?= old('is_active', $item->is_active) ? 'checked' : '' ?> class="w-5 h-5 rounded bg-card border-zinc-700 text-primary focus:ring-primary focus:ring-offset-zinc-900">
                <label for="is_active" class="text-sm font-medium text-white cursor-pointer select-none">
                    Available at this cinema
                    <span class="block text-zinc-600 font-normal mt-0.5">Allow customers to order this item at <?= esc($cinema->name) ?></span>
                </label>
            </div>
        </div>

        <div class="mt-8 pt-6 border-t border-zinc-800 flex gap-3">
            <button type="submit" class="px-6 py-2.5 bg-primary hover:bg-red-700 text-white font-medium rounded-lg transition-colors shadow-lg shadow-primary/30">
                <i class="fa-solid fa-save mr-2"></i> Save Inventory
            </button>
            <a href="<?= base_url('owner/food-inventory/' . $cinema->id) ?>" class="px-6 py-2.5 bg-card hover:bg-card text-white font-medium rounded-lg transition-colors border border-zinc-700">
                Cancel
            </a>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
