<?= $this->extend('layouts/owner') ?>

<?= $this->section('title') ?>Inventory Summary<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="mb-8">
    <div class="flex justify-between items-end">
        <div>
            <h1 class="text-3xl font-bold text-white mb-2">Inventory Summary</h1>
            <p class="text-zinc-600">Global overview of master products across all cinemas.</p>
        </div>
    </div>
</div>

<div class="bg-card border border-zinc-800 rounded-xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-card border-b border-zinc-800 text-xs uppercase tracking-wider text-zinc-600">
                <tr>
                    <th class="p-4 font-medium">Master Product</th>
                    <th class="p-4 font-medium">Cinema</th>
                    <th class="p-4 font-medium">Selling Price</th>
                    <th class="p-4 font-medium">Stock</th>
                    <th class="p-4 font-medium">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-800 text-sm text-zinc-500">
                <?php if (empty($inventory)): ?>
                <tr>
                    <td colspan="5" class="p-8 text-center text-zinc-600">
                        <i class="fa-solid fa-boxes-stacked text-4xl mb-3 block opacity-20"></i>
                        No inventory data found.
                    </td>
                </tr>
                <?php else: ?>
                    <?php foreach ($inventory as $item): ?>
                    <tr class="hover:bg-card/40 transition-colors">
                        <td class="p-4 font-medium text-white"><?= esc($item->product_name) ?></td>
                        <td class="p-4 text-zinc-500"><?= esc($item->cinema_name) ?></td>
                        <td class="p-4">Rp <?= number_format($item->selling_price, 0, ',', '.') ?></td>
                        <td class="p-4">
                            <?php if($item->stock <= 5): ?>
                                <span class="text-red-400 font-medium"><?= esc($item->stock) ?></span>
                            <?php else: ?>
                                <span class="text-zinc-500"><?= esc($item->stock) ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="p-4">
                            <?php if ($item->is_active): ?>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-500/10 text-green-400 border border-green-500/20">
                                    Active
                                </span>
                            <?php else: ?>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-500/10 text-red-400 border border-red-500/20">
                                    Inactive
                                </span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
