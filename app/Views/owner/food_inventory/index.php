<?= $this->extend('layouts/owner') ?>

<?= $this->section('title') ?>
<?= esc($title) ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="mb-6 -mt-2">
    <p class="text-zinc-600 text-sm">Select a cinema to manage its food & beverage inventory.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <?php foreach ($cinemas as $cinema): ?>
    <div class="bg-card border border-zinc-800 rounded-xl overflow-hidden hover:border-zinc-700 transition-colors">
        <div class="p-6">
            <h3 class="text-xl font-bold text-white mb-2"><?= esc($cinema->name) ?></h3>
            <p class="text-zinc-600 text-sm mb-6 line-clamp-2"><?= esc($cinema->address) ?></p>
            <a href="<?= base_url('owner/food-inventory/' . $cinema->id) ?>" class="inline-flex w-full justify-center items-center px-4 py-2 bg-primary hover:bg-red-700 text-white text-sm font-medium rounded-lg transition-colors shadow shadow-primary/30">
                Manage Inventory
            </a>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?= $this->endSection() ?>
