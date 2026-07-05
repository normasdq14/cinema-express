<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="mb-6">
    <h1 class="text-2xl font-bold text-white mb-2"><?= esc($title ?? 'Manager Dashboard') ?></h1>
    <p class="text-zinc-600 text-sm">Welcome to the Branch Manager Portal. Manage your cinema operations efficiently.</p>
</div>

<!-- Layout Engine Rendered HTML -->
<?= $layoutHtml ?>

<?= $this->endSection() ?>
