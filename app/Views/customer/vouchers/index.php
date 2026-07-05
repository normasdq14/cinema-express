<?= $this->extend('layouts/customer') ?>
<?= $this->section('title') ?>Voucer Saya<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
    <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-bold text-white mb-2"><i class="fa-solid fa-wallet text-primary mr-3"></i> Voucer Saya</h1>
            <p class="text-zinc-600">Kelola dan pantau voucer yang telah Anda klaim.</p>
        </div>
        <a href="<?= base_url('promotions') ?>" class="bg-primary/10 text-primary hover:bg-primary hover:text-black font-bold py-2.5 px-6 rounded-lg transition-colors">
            Cari Lebih Banyak Voucer
        </a>
    </div>

    <!-- TABS -->
    <div class="border-b border-zinc-800 mb-8 flex gap-8">
        <button onclick="switchTab('available')" id="tab-available" class="pb-4 font-bold border-b-2 border-primary text-primary transition-colors">
            Tersedia (<?= count($available) ?>)
        </button>
        <button onclick="switchTab('history')" id="tab-history" class="pb-4 font-bold border-b-2 border-transparent text-zinc-600 hover:text-zinc-500 transition-colors">
            Riwayat (<?= count($history) ?>)
        </button>
    </div>

    <!-- AVAILABLE VOUCHERS -->
    <div id="content-available" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php if (empty($available)): ?>
            <div class="col-span-full py-16 text-center border border-dashed border-zinc-800 rounded-xl bg-card/50">
                <i class="fa-solid fa-box-open text-4xl text-zinc-700 mb-4"></i>
                <h3 class="text-xl font-bold text-white mb-2">Tidak ada voucer tersedia</h3>
                <p class="text-zinc-600">Anda belum mengklaim voucer atau voucer sudah kedaluwarsa.</p>
            </div>
        <?php else: ?>
            <?php foreach ($available as $voucher): ?>
                <div class="bg-gradient-to-br from-zinc-900 to-zinc-950 border border-zinc-800 rounded-xl p-6 relative overflow-hidden flex flex-col">
                    <div class="flex justify-between items-start mb-4">
                        <div class="w-12 h-12 bg-primary/20 rounded-lg flex items-center justify-center text-primary">
                            <i class="fa-solid fa-ticket text-xl"></i>
                        </div>
                        <span class="text-xs font-bold px-2 py-1 bg-green-500/10 text-green-400 rounded border border-green-500/20">Siap Digunakan</span>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-1">
                        <?php if ($voucher->type === 'percentage'): ?>
                            <?= (float)$voucher->discount_value ?>% OFF
                        <?php else: ?>
                            Rp <?= number_format($voucher->discount_value, 0, ',', '.') ?> OFF
                        <?php endif; ?>
                    </h3>
                    <p class="text-zinc-600 text-sm mb-6">
                        <?php if (!empty($voucher->min_purchase)): ?>
                            Min. Belanja Rp <?= number_format($voucher->min_purchase, 0, ',', '.') ?>
                        <?php else: ?>
                            Tanpa minimum belanja
                        <?php endif; ?>
                    </p>
                    
                    <div class="mt-auto pt-4 border-t border-zinc-800/50">
                        <div class="flex justify-between items-center text-xs text-zinc-600">
                            <span>Berlaku hingga</span>
                            <span class="font-bold text-zinc-500"><?= date('d M Y', strtotime($voucher->end_date)) ?></span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- HISTORY VOUCHERS -->
    <div id="content-history" class="hidden grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php if (empty($history)): ?>
            <div class="col-span-full py-16 text-center border border-dashed border-zinc-800 rounded-xl bg-card/50">
                <i class="fa-solid fa-history text-4xl text-zinc-700 mb-4"></i>
                <h3 class="text-xl font-bold text-white mb-2">Tidak ada riwayat</h3>
                <p class="text-zinc-600">Anda tidak memiliki voucer yang telah digunakan atau kedaluwarsa.</p>
            </div>
        <?php else: ?>
            <?php foreach ($history as $voucher): ?>
                <div class="bg-card border border-zinc-800 rounded-xl p-6 relative overflow-hidden flex flex-col opacity-60 grayscale hover:grayscale-0 transition-all">
                    <div class="flex justify-between items-start mb-4">
                        <div class="w-12 h-12 bg-card rounded-lg flex items-center justify-center text-zinc-600">
                            <i class="fa-solid fa-ticket text-xl"></i>
                        </div>
                        <?php if ($voucher->is_used == 1): ?>
                            <span class="text-xs font-bold px-2 py-1 bg-blue-500/10 text-blue-400 rounded border border-blue-500/20">Digunakan</span>
                        <?php else: ?>
                            <span class="text-xs font-bold px-2 py-1 bg-red-500/10 text-red-400 rounded border border-red-500/20">Kedaluwarsa</span>
                        <?php endif; ?>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-1">
                        <?php if ($voucher->type === 'percentage'): ?>
                            <?= (float)$voucher->discount_value ?>% OFF
                        <?php else: ?>
                            Rp <?= number_format($voucher->discount_value, 0, ',', '.') ?> OFF
                        <?php endif; ?>
                    </h3>
                    
                    <div class="mt-auto pt-4 border-t border-zinc-800/50">
                        <?php if ($voucher->is_used == 1): ?>
                            <div class="flex justify-between items-center text-xs text-zinc-600">
                                <span>Digunakan pada</span>
                                <span class="font-bold text-zinc-500"><?= date('d M Y, H:i', strtotime($voucher->used_at)) ?></span>
                            </div>
                        <?php else: ?>
                            <div class="flex justify-between items-center text-xs text-zinc-600">
                                <span>Kedaluwarsa pada</span>
                                <span class="font-bold text-zinc-500"><?= date('d M Y', strtotime($voucher->end_date)) ?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<script>
function switchTab(tab) {
    if (tab === 'available') {
        document.getElementById('content-available').classList.remove('hidden');
        document.getElementById('content-history').classList.add('hidden');
        
        document.getElementById('tab-available').classList.add('border-primary', 'text-primary');
        document.getElementById('tab-available').classList.remove('border-transparent', 'text-zinc-600');
        
        document.getElementById('tab-history').classList.add('border-transparent', 'text-zinc-600');
        document.getElementById('tab-history').classList.remove('border-primary', 'text-primary');
    } else {
        document.getElementById('content-history').classList.remove('hidden');
        document.getElementById('content-available').classList.add('hidden');
        
        document.getElementById('tab-history').classList.add('border-primary', 'text-primary');
        document.getElementById('tab-history').classList.remove('border-transparent', 'text-zinc-600');
        
        document.getElementById('tab-available').classList.add('border-transparent', 'text-zinc-600');
        document.getElementById('tab-available').classList.remove('border-primary', 'text-primary');
    }
}
</script>
<?= $this->endSection() ?>
