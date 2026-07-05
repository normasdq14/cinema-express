<?= $this->extend('layouts/customer') ?>
<?= $this->section('title') ?>Promotions & Vouchers<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-16">
        <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">Promosi Saat Ini</h1>
        <p class="text-xl text-zinc-600 max-w-2xl mx-auto">Dapatkan penawaran terbaik untuk tiket film Anda. Jangan lewatkan penawaran eksklusif ini!</p>
    </div>

    <?php if (empty($promotions) && empty($vouchers)): ?>
        <div class="text-center py-20 bg-card border border-zinc-800 rounded-2xl">
            <i class="fa-solid fa-tags text-6xl text-zinc-700 mb-6"></i>
            <h3 class="text-2xl font-bold text-white mb-2">Tidak Ada Promosi Aktif</h3>
            <p class="text-zinc-600">Saat ini tidak ada promosi yang tersedia. Pantau terus!</p>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <?php foreach ($promotions as $promo): ?>
                <div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-2xl p-8 flex flex-col md:flex-row gap-8 hover:-translate-y-1 hover:shadow-xl hover:shadow-primary/10 transition-all duration-300 relative overflow-hidden group">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-primary/10 rounded-bl-full -z-0 group-hover:bg-primary/20 transition-colors"></div>
                    
                    <div class="w-full md:w-1/3 flex flex-col justify-center shrink-0 z-10">
                        <?php if (!empty($promo->banner_url)): ?>
                            <div class="w-full h-32 rounded-2xl overflow-hidden mb-4 border border-zinc-800">
                                <img src="<?= base_url('uploads/promotions/'.$promo->banner_url) ?>" alt="<?= esc($promo->title) ?>" class="w-full h-full object-cover">
                            </div>
                        <?php else: ?>
                            <div class="w-20 h-20 bg-primary/20 rounded-2xl flex items-center justify-center text-primary mb-4">
                                <i class="fa-solid fa-ticket-alt text-4xl transform -rotate-12"></i>
                            </div>
                        <?php endif; ?>
                        <h3 class="text-2xl font-bold text-white leading-tight"><?= esc($promo->title ?? 'Promo Spesial') ?></h3>
                        <?php if (isset($promo->discount_percent)): ?>
                            <div class="text-3xl font-black text-primary mt-2">Diskon <?= esc($promo->discount_percent) ?>%</div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="flex-grow z-10 flex flex-col justify-center">
                        <p class="text-zinc-600 leading-relaxed mb-6">
                            <?= nl2br(esc($promo->description)) ?>
                        </p>
                        
                        <div class="mt-auto space-y-3">
                            <div class="flex items-center gap-2 text-sm text-zinc-500 bg-card/50 p-2 rounded-lg">
                                <i class="fa-solid fa-calendar-alt text-primary w-5 text-center"></i>
                                <span>Berlaku hingga: <strong class="text-white"><?= date('d M Y', strtotime($promo->end_date)) ?></strong></span>
                            </div>
                            <?php if (isset($promo->code) && !empty($promo->code)): ?>
                            <div class="flex items-center gap-2 text-sm text-zinc-500 bg-card/50 p-2 rounded-lg">
                                <i class="fa-solid fa-barcode text-primary w-5 text-center"></i>
                                <span>Kode Promo: <strong class="text-white font-mono bg-card px-2 py-0.5 rounded border border-zinc-700"><?= esc($promo->code) ?></strong></span>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        </div>

        <?php if (!empty($vouchers)): ?>
        <div class="mt-20">
            <h2 class="text-3xl font-bold text-white mb-8 text-center"><i class="fa-solid fa-gift text-primary mr-3"></i> Voucer Tersedia</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($vouchers as $voucher): ?>
                    <div class="bg-card border border-zinc-800 rounded-xl p-6 relative overflow-hidden flex flex-col hover:border-primary/50 transition-colors">
                        <div class="absolute -top-4 -right-4 w-24 h-24 bg-primary/10 rounded-full blur-xl z-0"></div>
                        
                        <div class="flex items-center gap-4 mb-4 relative z-10">
                            <div class="w-12 h-12 bg-primary/20 rounded-lg flex items-center justify-center text-primary shrink-0">
                                <i class="fa-solid fa-percent text-xl"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-white">
                                    <?php if ($voucher->type === 'percentage'): ?>
                                        Diskon <?= (float)$voucher->discount_value ?>%
                                    <?php else: ?>
                                        Potongan Rp <?= number_format($voucher->discount_value, 0, ',', '.') ?>
                                    <?php endif; ?>
                                </h3>
                                <?php if (!empty($voucher->min_purchase)): ?>
                                    <p class="text-sm text-zinc-600">Min. Belanja Rp <?= number_format($voucher->min_purchase, 0, ',', '.') ?></p>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="text-sm text-zinc-600 space-y-1 mb-6 flex-grow relative z-10">
                            <p><i class="fa-regular fa-clock w-4"></i> Berlaku hingga <?= date('d M Y', strtotime($voucher->end_date)) ?></p>
                            <?php if ($voucher->voucher_type === 'claim_required' && !empty($voucher->claim_limit)): ?>
                                <?php $remaining = max(0, $voucher->claim_limit - $voucher->total_claimed); ?>
                                <p><i class="fa-solid fa-users w-4"></i> Tersisa <?= $remaining ?> klaim</p>
                            <?php endif; ?>
                        </div>

                        <div class="mt-auto relative z-10">
                            <?php if ($voucher->voucher_type === 'claim_required'): ?>
                                <?php if ($voucher->has_claimed): ?>
                                    <button disabled class="w-full py-2.5 rounded-lg bg-card text-zinc-600 font-bold border border-zinc-700 cursor-not-allowed">
                                        <i class="fa-solid fa-check mr-2"></i> Diklaim
                                    </button>
                                <?php elseif (!empty($voucher->claim_limit) && $voucher->total_claimed >= $voucher->claim_limit): ?>
                                    <button disabled class="w-full py-2.5 rounded-lg bg-red-500/10 text-red-400 font-bold border border-red-500/20 cursor-not-allowed">
                                        Klaim Habis
                                    </button>
                                <?php else: ?>
                                    <button onclick="claimVoucher(<?= $voucher->id ?>)" class="w-full py-2.5 rounded-lg bg-primary text-black hover:bg-primary-dark font-bold transition-colors">
                                        Klaim Voucer
                                    </button>
                                <?php endif; ?>
                            <?php else: ?>
                                <!-- Public Code -->
                                <div class="w-full text-center py-2.5 rounded-lg bg-card border border-zinc-700 border-dashed">
                                    <span class="text-xs text-zinc-600 block mb-1">Gunakan Kode Promo</span>
                                    <span class="font-mono font-bold tracking-wider text-white"><?= esc($voucher->code) ?></span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<script>
function showToast(message, type = 'success') {
    const bgColor = type === 'success' ? 'bg-green-600' : 'bg-red-600';
    const icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
    
    const toast = $(`
        <div class="fixed top-24 right-4 z-50 flex items-center gap-3 px-5 py-3.5 rounded-xl shadow-2xl text-white transform transition-all duration-300 translate-x-full opacity-0 ${bgColor}">
            <i class="fa-solid ${icon} text-xl"></i>
            <p class="font-medium text-sm shadow-sm">${message}</p>
        </div>
    `);
    
    $('body').append(toast);
    
    // Animate in
    setTimeout(() => {
        toast.removeClass('translate-x-full opacity-0');
    }, 10);
    
    // Remove after 3s
    setTimeout(() => {
        toast.addClass('translate-x-full opacity-0');
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

function claimVoucher(voucherId) {
    <?php if (!session()->get('userId')): ?>
        window.location.href = '<?= base_url('login') ?>';
        return;
    <?php endif; ?>

    const btn = event.target;
    const ogText = btn.innerHTML;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Memproses...';
    btn.disabled = true;

    $.ajax({
        url: '<?= base_url('customer/vouchers/claim') ?>',
        type: 'POST',
        data: {
            voucher_id: voucherId,
            '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
        },
        success: function(res) {
            if (res.success) {
                showToast(res.message, 'success');
                setTimeout(() => window.location.reload(), 1500);
            } else {
                showToast(res.message, 'error');
                btn.innerHTML = ogText;
                btn.disabled = false;
            }
        },
        error: function() {
            showToast('Terjadi kesalahan. Silakan coba lagi.', 'error');
            btn.innerHTML = ogText;
            btn.disabled = false;
        }
    });
}
</script>
<?= $this->endSection() ?>
