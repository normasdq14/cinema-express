<?= $this->extend('layouts/owner') ?>
<?= $this->section('content') ?>

<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-white">Detail Bioskop</h1>
        <nav class="text-sm text-zinc-600 mt-1">
            <i class="fa-solid fa-house mr-1"></i>
            <a href="<?= base_url('owner/dashboard') ?>" class="hover:text-white">Dashboard</a>
            <i class="fa-solid fa-chevron-right text-xs mx-2"></i>
            <a href="<?= base_url('owner/cinemas') ?>" class="hover:text-white">Bioskop</a>
            <i class="fa-solid fa-chevron-right text-xs mx-2"></i>
            <span class="text-zinc-500 font-medium truncate max-w-xs"><?= esc($cinema->name) ?></span>
        </nav>
    </div>
    <div class="flex gap-2">
        <?php if (can('cinemas.edit')): ?>
        <a href="<?= base_url('owner/cinemas/edit/'.$cinema->id) ?>"
           class="inline-flex items-center gap-2 bg-zinc-700 hover:bg-zinc-600 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors">
            <i class="fa-solid fa-pen"></i> Edit
        </a>
        <?php endif; ?>
        <a href="<?= base_url('owner/cinemas') ?>"
           class="inline-flex items-center gap-2 bg-card hover:bg-card border border-zinc-700 text-zinc-500 text-sm font-medium px-4 py-2 rounded-lg transition-colors">
            <i class="fa-solid fa-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <!-- Detail Panel -->
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-card border border-zinc-800 rounded-xl p-6">
            <div class="flex justify-between items-start mb-6">
                <div>
                    <h2 class="text-2xl font-bold text-white mb-1"><?= esc($cinema->name) ?></h2>
                    <p class="text-zinc-600 text-sm"><i class="fa-solid fa-location-dot mr-1"></i> <?= esc($cinema->city) ?></p>
                </div>
            </div>

            <dl class="grid grid-cols-1 md:grid-cols-2 gap-y-4 gap-x-6 text-sm mb-6 pb-6 border-b border-zinc-800">
                <div class="md:col-span-2">
                    <dt class="text-zinc-600 mb-1">Alamat</dt>
                    <dd class="text-white font-medium"><?= nl2br(esc($cinema->address)) ?></dd>
                </div>
            </dl>
            
            <dl class="grid grid-cols-2 gap-4 text-sm">
                <div>
                    <dt class="text-zinc-600 mb-1">Dibuat Pada</dt>
                    <dd class="text-white font-medium"><?= date('d M Y, H:i', strtotime($cinema->created_at)) ?></dd>
                </div>
                <div>
                    <dt class="text-zinc-600 mb-1">Terakhir Diperbarui</dt>
                    <dd class="text-white font-medium"><?= date('d M Y, H:i', strtotime($cinema->updated_at)) ?></dd>
                </div>
            </dl>
        </div>
    </div>

    <!-- Right Panel: Studios Summary -->
    <div class="space-y-6">
        <div class="bg-card border border-zinc-800 rounded-xl p-6">
            <h3 class="text-base font-semibold text-white mb-4 pb-3 border-b border-zinc-800">Studio di Bioskop Ini</h3>
            <div class="text-center py-8 text-zinc-600">
                <i class="fa-solid fa-person-booth text-4xl mb-3 block opacity-20"></i>
                <p class="text-sm">Manajemen studio terintegrasi di sini.</p>
            </div>
            <a href="<?= base_url('owner/studios?cinema_id=' . $cinema->id) ?>" class="block w-full text-center text-sm font-medium text-primary hover:text-white hover:bg-card border border-zinc-800 rounded-lg py-2 mt-4 transition-colors">
                Kelola Studio
            </a>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
