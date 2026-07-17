<?= $this->extend('layouts/owner') ?>

<?= $this->section('title') ?>
<?= esc($title) ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="flex items-center justify-between mb-6">
    <div class="flex items-center gap-4">
        <a href="<?= base_url('owner/food-inventory') ?>" class="w-10 h-10 rounded-full bg-card flex items-center justify-center text-zinc-600 hover:text-white hover:bg-card transition-colors">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-white tracking-tight"><?= esc($title) ?></h1>
            <p class="text-zinc-600 text-sm mt-1">Manage price and stock for this cinema.</p>
        </div>
    </div>
</div>

<div class="bg-card border border-zinc-800 rounded-xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm text-zinc-600">
            <thead class="text-xs text-zinc-600 uppercase bg-card/50 border-b border-zinc-800">
                <tr>
                    <th scope="col" class="px-6 py-4 font-medium">Item Name</th>
                    <th scope="col" class="px-6 py-4 font-medium">Default Price</th>
                    <th scope="col" class="px-6 py-4 font-medium">Selling Price</th>
                    <th scope="col" class="px-6 py-4 font-medium">Stock</th>
                    <th scope="col" class="px-6 py-4 font-medium">Status</th>
                    <th scope="col" class="px-6 py-4 font-medium text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-800">
                <?php if (empty($items)): ?>
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center">
                        <i class="fa-solid fa-burger text-4xl text-zinc-600 mb-4 block"></i>
                        <p class="text-zinc-600">No food items available in the master database.</p>
                    </td>
                </tr>
                <?php else: ?>
                    <?php foreach ($items as $item): ?>
                    <tr class="hover:bg-card/50 transition-colors">
                        <td class="px-6 py-4 font-medium text-white">
                            <?= esc($item->name) ?>
                        </td>
                        <td class="px-6 py-4">Rp <?= number_format($item->default_price, 0, ',', '.') ?></td>
                        <td class="px-6 py-4">
                            <?php if ($item->selling_price !== null): ?>
                                Rp <?= number_format($item->selling_price, 0, ',', '.') ?>
                            <?php else: ?>
                                <span class="text-zinc-600 italic">Not set</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4">
                            <?php if ($item->stock !== null): ?>
                                <?= $item->stock ?>
                            <?php else: ?>
                                <span class="text-zinc-600 italic">Not set</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4">
                            <?php if ($item->cinema_active === '1' || $item->cinema_active === 1): ?>
                                <span class="inline-flex items-center gap-1.5 py-1 px-2.5 rounded-md text-xs font-medium bg-green-500/10 text-green-500 border border-green-500/20">
                                    <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span> Active
                                </span>
                            <?php else: ?>
                                <span class="inline-flex items-center gap-1.5 py-1 px-2.5 rounded-md text-xs font-medium bg-red-500/10 text-red-500 border border-red-500/20">
                                    <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> Inactive
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="<?= base_url('owner/food-inventory/' . $item->food_item_id . '/edit/' . $cinema->id) ?>" class="text-primary hover:text-primary-dark font-medium text-sm flex items-center justify-end gap-1 transition-colors">
                                <i class="fa-solid fa-pen-to-square"></i> Edit
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
