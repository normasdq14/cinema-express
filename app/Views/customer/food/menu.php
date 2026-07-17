<?= $this->extend('layouts/customer') ?>

<?= $this->section('title') ?>
<?= esc($title ?? 'Menu Makanan & Minuman') ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php if (isset($require_cinema) && $require_cinema): ?>
<div class="text-center py-20">
    <i class="fa-solid fa-location-dot text-6xl text-zinc-600 mb-6"></i>
    <h2 class="text-3xl font-bold text-white mb-4">Silakan Pilih Bioskop</h2>
    <p class="text-zinc-600 mb-8 max-w-md mx-auto">Untuk melihat menu Makanan & Minuman yang tersedia, silakan pilih bioskop pilihan Anda terlebih dahulu dari navigasi di atas.</p>
</div>
<?php else: ?>

<div class="container mx-auto px-4 py-8">
    <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-bold text-white mb-2">Menu Makanan & Minuman</h1>
            <p class="text-zinc-600">Pesan camilan dan minuman untuk waktu nonton Anda.</p>
        </div>
        <a href="<?= base_url('food/cart') ?>" class="relative inline-flex items-center gap-2 bg-primary hover:bg-red-700 text-white font-semibold px-6 py-3 rounded-xl transition-all shadow-lg shadow-primary/30">
            <i class="fa-solid fa-cart-shopping"></i> Keranjang Saya
            <span id="cart-badge" class="absolute -top-2 -right-2 bg-card text-primary text-xs font-bold px-2 py-0.5 rounded-full hidden">0</span>
        </a>
    </div>
<?php if (empty($categories)): ?>
        <div class="text-center py-20 bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] rounded-2xl border border-zinc-800">
            <i class="fa-solid fa-burger text-6xl text-zinc-600 mb-4 block"></i>
            <h2 class="text-xl font-bold text-white mb-2">Menu Tidak Tersedia</h2>
            <p class="text-zinc-600">Kami sedang memperbarui menu makanan dan minuman kami.</p>
        </div>
    <?php else: ?>
        <div class="space-y-12">
            <?php foreach ($categories as $category): ?>
                <?php if (isset($itemsByCategory[$category->id]) && count($itemsByCategory[$category->id]) > 0): ?>
                    <div>
                        <div class="flex items-center gap-4 mb-6">
                            <?php if ($category->image): ?>
                                <img src="<?= base_url('uploads/food_categories/' . $category->image) ?>" alt="<?= esc($category->name) ?>" class="w-12 h-12 rounded-lg object-cover border border-zinc-700">
                            <?php else: ?>
                                <div class="w-12 h-12 rounded-lg bg-card flex items-center justify-center text-zinc-600">
                                    <i class="fa-solid fa-utensils text-xl"></i>
                                </div>
                            <?php endif; ?>
                            <div>
                                <h2 class="text-2xl font-bold text-white"><?= esc($category->name) ?></h2>
                                <?php if ($category->description): ?>
                                    <p class="text-sm text-zinc-600 mt-1"><?= esc($category->description) ?></p>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                            <?php foreach ($itemsByCategory[$category->id] as $item): ?>
                                <div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-2xl overflow-hidden hover:border-zinc-700 transition-colors group flex flex-col h-full">
                                    <!-- Image -->
                                    <div class="aspect-[4/3] bg-card relative">
                                        <?php if ($item->image): ?>
                                            <img src="<?= base_url('uploads/food_items/' . $item->image) ?>" alt="<?= esc($item->name) ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                        <?php else: ?>
                                            <div class="w-full h-full flex items-center justify-center text-zinc-700">
                                                <i class="fa-solid fa-image text-4xl"></i>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <?php if ($item->stock <= 0): ?>
                                            <div class="absolute inset-0 bg-black/60 flex items-center justify-center backdrop-blur-sm">
                                                <span class="bg-red-500 text-white text-sm font-bold px-4 py-1.5 rounded-full shadow-lg">Habis</span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <!-- Content -->
                                    <div class="p-5 flex flex-col flex-grow">
                                        <h3 class="text-lg font-bold text-white mb-1"><?= esc($item->name) ?></h3>
                                        <p class="text-sm text-zinc-600 mb-4 line-clamp-2 flex-grow"><?= esc($item->description) ?></p>
                                        
                                        <div class="flex items-center justify-between mt-auto">
                                            <span class="text-xl font-bold text-primary">Rp <?= number_format($item->price, 0, ',', '.') ?></span>
                                            
                                            <?php if ($item->stock > 0): ?>
                                                <button onclick="addToCart(<?= $item->id ?>)" class="w-10 h-10 rounded-full bg-card hover:bg-primary text-white flex items-center justify-center transition-colors shadow shadow-black/50 tooltip" data-tip="Tambah ke Keranjang">
                                                    <i class="fa-solid fa-plus"></i>
                                                </button>
                                            <?php else: ?>
                                                <button disabled class="w-10 h-10 rounded-full bg-card/50 text-zinc-600 flex items-center justify-center cursor-not-allowed">
                                                    <i class="fa-solid fa-plus"></i>
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?php endif; // end of require_cinema check ?>

<!-- Add to cart toast -->
<div id="toast-container" class="fixed bottom-5 right-5 z-50 flex flex-col gap-2"></div>

<script>
    // Initial cart badge update if available from session
    <?php if(session()->has('food_cart')): ?>
        updateCartBadge(<?= array_sum(session()->get('food_cart')) ?>);
    <?php endif; ?>

    function updateCartBadge(count) {
        const badge = document.getElementById('cart-badge');
        if (count > 0) {
            badge.textContent = count;
            badge.classList.remove('hidden');
        } else {
            badge.classList.add('hidden');
        }
    }

    function showToast(message, isSuccess = true) {
        const container = document.getElementById('toast-container');
        const toast = document.createElement('div');
        const icon = isSuccess ? '<i class="fa-solid fa-check-circle text-green-500"></i>' : '<i class="fa-solid fa-circle-exclamation text-red-500"></i>';
        
        toast.className = `flex items-center gap-3 px-4 py-3 rounded-lg shadow-lg transform transition-all duration-300 translate-y-10 opacity-0 bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border ${isSuccess ? 'border-green-500/20' : 'border-red-500/20'}`;
        toast.innerHTML = `${icon} <span class="text-sm font-medium text-white">${message}</span>`;
        
        container.appendChild(toast);
        
        // Animate in
        setTimeout(() => {
            toast.classList.remove('translate-y-10', 'opacity-0');
        }, 10);
        
        // Remove after 3s
        setTimeout(() => {
            toast.classList.add('translate-y-10', 'opacity-0');
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    }

    function addToCart(itemId) {
        const formData = new FormData();
        formData.append('item_id', itemId);
        formData.append('quantity', 1);

        fetch('<?= base_url('food/api/cart/add') ?>', {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateCartBadge(data.cart_count);
                showToast(data.message, true);
            } else {
                showToast(data.message, false);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('Terjadi kesalahan.', false);
        });
    }
</script>

<?= $this->endSection() ?>
