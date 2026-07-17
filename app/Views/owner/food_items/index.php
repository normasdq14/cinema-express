<?= $this->extend('layouts/owner') ?>
<?= $this->section('content') ?>

<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-white">Food Items</h1>
        <nav class="text-sm text-zinc-600 mt-1">
            <i class="fa-solid fa-house mr-1"></i>
            <a href="<?= base_url('owner/dashboard') ?>" class="hover:text-white">Dashboard</a>
            <i class="fa-solid fa-chevron-right text-xs mx-2"></i>
            <span class="text-zinc-500 font-medium">Food Items</span>
        </nav>
    </div>
    <a href="<?= base_url('owner/food-items/create') ?>"
       class="inline-flex items-center gap-2 bg-primary hover:bg-red-700 text-white font-medium px-4 py-2 rounded-lg shadow-lg shadow-primary/30 transition-all">
        <i class="fa-solid fa-plus"></i> Add Item
    </a>
</div>
<div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-card/50 border-b border-zinc-800 text-xs uppercase tracking-wider text-zinc-600">
                    <th class="p-4 font-medium">Item</th>
                    <th class="p-4 font-medium">Category</th>
                    <th class="p-4 font-medium">Default Price</th>
                    <th class="p-4 font-medium">Status</th>
                    <th class="p-4 font-medium text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-800 text-sm text-zinc-500">
                <?php if (empty($items)): ?>
                <tr>
                    <td colspan="5" class="p-8 text-center text-zinc-600">
                        <i class="fa-solid fa-burger text-4xl mb-3 block opacity-20"></i>
                        No food items found.
                    </td>
                </tr>
                <?php else: ?>
                    <?php foreach ($items as $item): ?>
                    <tr class="hover:bg-card/40 transition-colors group">
                        <td class="p-4">
                            <div class="flex items-center gap-3">
                                <?php if ($item->image): ?>
                                    <img src="<?= base_url('uploads/food_items/' . $item->image) ?>" class="w-10 h-10 rounded object-cover border border-zinc-700">
                                <?php else: ?>
                                    <div class="w-10 h-10 rounded bg-card flex items-center justify-center text-zinc-600">
                                        <i class="fa-solid fa-image"></i>
                                    </div>
                                <?php endif; ?>
                                <div>
                                    <div class="font-medium text-white"><?= esc($item->name) ?></div>
                                    <div class="text-xs text-zinc-600 max-w-[150px] truncate"><?= esc($item->description) ?></div>
                                </div>
                            </div>
                        </td>
                        <td class="p-4">
                            <span class="inline-flex items-center px-2 py-1 rounded bg-card text-zinc-500 text-xs border border-zinc-700">
                                <?= esc($item->category_name) ?>
                            </span>
                        </td>
                        <td class="p-4 font-medium text-white">
                            Rp <?= number_format($item->default_price, 0, ',', '.') ?>
                        </td>
                        <td class="p-4">
                            <?php if ($item->is_active): ?>
                                <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-green-500/10 text-green-400 border border-green-500/20">Active</span>
                            <?php else: ?>
                                <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-card text-zinc-600 border border-zinc-700">Inactive</span>
                            <?php endif; ?>
                        </td>
                        <td class="p-4 text-right">
                            <div class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                <a href="<?= base_url('owner/food-items/edit/'.$item->id) ?>" class="w-8 h-8 rounded-lg bg-card hover:bg-blue-500/10 text-zinc-600 hover:text-blue-400 flex items-center justify-center transition-colors tooltip" data-tip="Edit">
                                    <i class="fa-solid fa-pen-to-square text-xs"></i>
                                </a>
                                <a href="<?= base_url('owner/food-items/delete/'.$item->id) ?>" onclick="return confirm('Are you sure you want to delete this item?')" class="w-8 h-8 rounded-lg bg-card hover:bg-red-500/10 text-zinc-600 hover:text-red-400 flex items-center justify-center transition-colors tooltip" data-tip="Delete">
                                    <i class="fa-solid fa-trash text-xs"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
