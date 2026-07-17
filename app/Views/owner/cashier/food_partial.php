<!-- Food & Beverage Selection Area -->
<h2 class="text-white font-bold text-lg mb-4 border-b border-zinc-800 pb-2">Food & Beverage</h2>
<div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 pb-4">
    <?php foreach ($foodItems as $item): ?>
    <div class="bg-card/50 hover:bg-card border border-zinc-700/50 rounded-xl p-3 cursor-pointer transition-colors relative" 
         onclick="addFoodToCart(<?= $item->id ?>, '<?= esc(addslashes($item->name)) ?>', <?= $item->price ?>)">
        
        <?php if ($item->image): ?>
            <div class="w-full h-24 mb-2 overflow-hidden rounded-lg bg-card">
                <img src="<?= base_url('uploads/food_items/' . $item->image) ?>" alt="<?= esc($item->name) ?>" class="w-full h-full object-cover">
            </div>
        <?php else: ?>
            <div class="w-full h-24 mb-2 rounded-lg bg-card flex items-center justify-center text-zinc-600">
                <i class="fa-solid fa-burger text-3xl"></i>
            </div>
        <?php endif; ?>

        <h3 class="text-white font-bold text-sm mb-1 leading-tight line-clamp-2" style="min-height: 2.5rem;"><?= esc($item->name) ?></h3>
        <span class="text-primary text-xs font-bold">
            Rp <?= number_format($item->price, 0, ',', '.') ?>
        </span>
        
        <div class="absolute top-2 right-2 bg-black/60 text-white text-xs px-2 py-0.5 rounded backdrop-blur-sm">
            Stok: <?= $item->stock ?>
        </div>
    </div>
    <?php endforeach; ?>
</div>
