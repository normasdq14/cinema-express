<!-- Food & Beverage Selection Area -->
<h2 class="text-white font-bold text-lg mb-4 border-b border-zinc-800 pb-2">Food & Beverage</h2>
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4 pb-4">
    <?php foreach ($foodItems as $item): ?>
    <div class="bg-card/50 hover:bg-card border border-zinc-700/50 rounded-xl p-4 cursor-pointer transition-colors" 
         onclick="addFoodToCart(<?= $item->id ?>, '<?= esc(addslashes($item->name)) ?>', <?= $item->price ?>)">
        
        <?php if ($item->image): ?>
            <div class="w-full h-32 mb-3 overflow-hidden rounded-lg bg-card border border-zinc-700/50">
                <img src="<?= base_url('uploads/food_items/' . $item->image) ?>" alt="<?= esc($item->name) ?>" class="w-full h-full object-cover">
            </div>
        <?php else: ?>
            <div class="w-full h-32 mb-3 rounded-lg bg-card flex items-center justify-center text-zinc-600 border border-zinc-700/50">
                <i class="fa-solid fa-burger text-4xl"></i>
            </div>
        <?php endif; ?>

        <div class="flex justify-between items-start mb-2">
            <h3 class="text-white font-bold line-clamp-1"><?= esc($item->name) ?></h3>
            <span class="bg-primary/20 text-primary text-xs font-bold px-2 py-1 rounded-md">
                Rp <?= number_format($item->price, 0, ',', '.') ?>
            </span>
        </div>
        <div class="text-zinc-600 text-sm flex items-center gap-2 mb-1">
            <i class="fa-solid fa-box w-4"></i> Stok: <?= $item->stock ?>
        </div>
        <div class="text-zinc-600 text-sm flex items-center gap-2">
            <i class="fa-solid fa-utensils w-4"></i> F&B Item
        </div>
    </div>
    <?php endforeach; ?>
</div>
