<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>



<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <!-- Detail Panel -->
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-card border border-zinc-800 rounded-xl p-6">
            <div class="flex justify-between items-start mb-6">
                <div>
                    <h2 class="text-2xl font-bold text-white mb-1"><?= esc($cinema->name) ?></h2>
                    <p class="text-zinc-500 text-sm"><i class="fa-solid fa-location-dot mr-1"></i> <?= esc($cinema->city) ?></p>
                </div>

            </div>

            <dl class="grid grid-cols-1 md:grid-cols-2 gap-y-4 gap-x-6 text-sm mb-6 pb-6 border-b border-zinc-800">
                <div class="md:col-span-2">
                    <dt class="text-zinc-600 mb-1">Address</dt>
                    <dd class="text-white font-medium"><?= nl2br(esc($cinema->address)) ?></dd>
                </div>

            </dl>
            
            <dl class="grid grid-cols-2 gap-4 text-sm">
                <div>
                    <dt class="text-zinc-600 mb-1">Created At</dt>
                    <dd class="text-white font-medium"><?= date('d M Y, H:i', strtotime($cinema->created_at)) ?></dd>
                </div>
                <div>
                    <dt class="text-zinc-600 mb-1">Last Updated</dt>
                    <dd class="text-white font-medium"><?= date('d M Y, H:i', strtotime($cinema->updated_at)) ?></dd>
                </div>
            </dl>
        </div>
    </div>

    <!-- Right Panel: Studios Summary (Placeholder for next stage) -->
    <div class="space-y-6">
        <div class="bg-card border border-zinc-800 rounded-xl p-6">
            <h3 class="text-base font-semibold text-white mb-4 pb-3 border-b border-zinc-800">Studios at this Cinema</h3>
            <div class="text-center py-8 text-zinc-600">
                <i class="fa-solid fa-person-booth text-4xl mb-3 block opacity-20"></i>
                <p class="text-sm">Studio management will be integrated here.</p>
            </div>
            <a href="<?= base_url('admin/studios?cinema_id=' . $cinema->id) ?>" class="block w-full text-center text-sm font-medium text-primary hover:text-white hover:bg-card border border-zinc-800 rounded-lg py-2 mt-4 transition-colors">
                Manage Studios
            </a>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
