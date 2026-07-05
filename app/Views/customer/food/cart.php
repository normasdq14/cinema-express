<?= $this->extend('layouts/customer') ?>

<?= $this->section('title') ?>
<?= esc($title ?? 'Keranjang Saya') ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php if (isset($cinema_mismatch) && $cinema_mismatch): ?>
<div class="text-center py-20">
    <i class="fa-solid fa-triangle-exclamation text-6xl text-yellow-500 mb-6"></i>
    <h2 class="text-3xl font-bold text-white mb-4">Bioskop Berubah</h2>
    <p class="text-zinc-600 mb-8 max-w-md mx-auto">Keranjang Anda berisi item dari bioskop yang berbeda. Apakah Anda ingin mengosongkan keranjang dan memulai ulang untuk bioskop baru ini?</p>
    <div class="flex gap-4 justify-center">
        <button onclick="clearCart()" class="bg-primary hover:bg-red-700 text-white px-6 py-3 rounded-lg font-medium transition-colors shadow-lg shadow-primary/30">
            <i class="fa-solid fa-trash mr-2"></i> Kosongkan Keranjang
        </button>
        <a href="<?= base_url('food/menu') ?>" class="bg-card hover:bg-card text-white px-6 py-3 rounded-lg font-medium transition-colors border border-zinc-700">
            Batal
        </a>
    </div>
</div>

<script>
function clearCart() {
    fetch('<?= base_url('food/api/cart/clear') ?>', {
        method: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    }).then(res => res.json()).then(data => {
        if(data.success) {
            window.location.reload();
        }
    });
}
</script>
<?php else: ?>

<div class="container mx-auto px-4 py-8">
    <div class="flex items-center gap-4 mb-8">
        <a href="<?= base_url('food/menu') ?>" class="w-10 h-10 rounded-full bg-card hover:bg-card text-white flex items-center justify-center transition-colors">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <h1 class="text-3xl font-bold text-white">Keranjang Saya</h1>
    </div>
<?php if (empty($cartItems)): ?>
        <div class="text-center py-20 bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] rounded-2xl border border-zinc-800 max-w-2xl mx-auto">
            <div class="w-24 h-24 rounded-full bg-card/50 flex items-center justify-center mx-auto mb-6">
                <i class="fa-solid fa-cart-arrow-down text-4xl text-zinc-600"></i>
            </div>
            <h2 class="text-2xl font-bold text-white mb-2">Keranjang Anda kosong</h2>
            <p class="text-zinc-600 mb-8">Sepertinya Anda belum menambahkan camilan apapun.</p>
            <a href="<?= base_url('food/menu') ?>" class="inline-flex items-center gap-2 bg-primary hover:bg-red-700 text-white font-semibold px-8 py-3 rounded-xl transition-all shadow-lg shadow-primary/30">
                Lihat Menu
            </a>
        </div>
    <?php else: ?>
        <div class="flex flex-col lg:flex-row gap-8">
            
            <!-- Cart Items -->
            <div class="lg:w-2/3 space-y-4">
                <div class="flex justify-end mb-2">
                    <button onclick="clearCart()" class="text-sm text-red-400 hover:text-red-300 font-medium flex items-center gap-2 transition-colors">
                        <i class="fa-solid fa-trash-can"></i> Kosongkan Keranjang
                    </button>
                </div>
                
                <div id="cart-items-container" class="space-y-4">
                    <?php foreach ($cartItems as $item): ?>
                        <div id="cart-item-<?= $item['id'] ?>" class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-2xl p-4 flex flex-col sm:flex-row gap-4 items-center relative">
                            <!-- Image -->
                            <div class="w-24 h-24 rounded-xl bg-card flex-shrink-0 relative overflow-hidden">
                                <?php if ($item['image']): ?>
                                    <img src="<?= base_url('uploads/food_items/' . $item['image']) ?>" alt="<?= esc($item['name']) ?>" class="w-full h-full object-cover">
                                <?php else: ?>
                                    <div class="w-full h-full flex items-center justify-center text-zinc-700">
                                        <i class="fa-solid fa-image text-2xl"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <!-- Details -->
                            <div class="flex-grow text-center sm:text-left w-full">
                                <h3 class="text-lg font-bold text-white mb-1"><?= esc($item['name']) ?></h3>
                                <div class="text-primary font-bold">Rp <?= number_format($item['price'], 0, ',', '.') ?></div>
                                <?php if ($item['stock'] < 10): ?>
                                    <div class="text-xs text-orange-400 mt-1">Sisa <?= $item['stock'] ?> stok</div>
                                <?php endif; ?>
                            </div>
                            
                            <!-- Controls -->
                            <div class="flex items-center gap-6 sm:ml-auto w-full sm:w-auto justify-between sm:justify-end">
                                <!-- Quantity -->
                                <div class="flex items-center bg-card rounded-lg border border-zinc-800 p-1">
                                    <button onclick="updateQty(<?= $item['id'] ?>, -1)" class="w-8 h-8 rounded text-zinc-600 hover:text-white hover:bg-card flex items-center justify-center transition-colors">
                                        <i class="fa-solid fa-minus text-xs"></i>
                                    </button>
                                    <span id="qty-<?= $item['id'] ?>" class="w-10 text-center font-medium text-white"><?= $item['quantity'] ?></span>
                                    <button onclick="updateQty(<?= $item['id'] ?>, 1)" class="w-8 h-8 rounded text-zinc-600 hover:text-white hover:bg-card flex items-center justify-center transition-colors">
                                        <i class="fa-solid fa-plus text-xs"></i>
                                    </button>
                                </div>
                                
                                <!-- Subtotal -->
                                <div class="hidden sm:block w-28 text-right font-bold text-white text-lg" id="subtotal-<?= $item['id'] ?>">
                                    Rp <?= number_format($item['subtotal'], 0, ',', '.') ?>
                                </div>
                                
                                <!-- Remove -->
                                <button onclick="removeItem(<?= $item['id'] ?>)" class="text-zinc-600 hover:text-red-500 transition-colors tooltip" data-tip="Hapus">
                                    <i class="fa-solid fa-xmark text-xl"></i>
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <!-- Order Summary -->
            <div class="lg:w-1/3">
                <div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-2xl p-6 sticky top-24">
                    <h2 class="text-xl font-bold text-white mb-6">Ringkasan Pesanan</h2>
                    
                    <div class="space-y-4 mb-6">
                        <div class="flex justify-between items-center text-zinc-600">
                            <span>Total Item</span>
                            <span id="summary-count" class="text-white font-medium"><?= count($cartItems) ?></span>
                        </div>
                        <div class="border-t border-zinc-800 pt-4 flex justify-between items-center">
                            <span class="text-lg font-bold text-white">Estimasi Total</span>
                            <span id="summary-total" class="text-2xl font-bold text-primary">Rp <?= number_format($total, 0, ',', '.') ?></span>
                        </div>
                    </div>
                    
                    <a href="<?= base_url('food/checkout') ?>" class="w-full inline-flex items-center justify-center gap-2 bg-primary hover:bg-red-700 text-white font-bold py-4 rounded-xl transition-all shadow-lg shadow-primary/30 text-lg">
                        Lanjut Pembayaran <i class="fa-solid fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>
            
        </div>
    <?php endif; ?>
</div>

<div id="toast-container" class="fixed bottom-5 right-5 z-50 flex flex-col gap-2"></div>

<script>
    function showToast(message, isSuccess = true) {
        const container = document.getElementById('toast-container');
        const toast = document.createElement('div');
        const icon = isSuccess ? '<i class="fa-solid fa-check-circle text-green-500"></i>' : '<i class="fa-solid fa-circle-exclamation text-red-500"></i>';
        
        toast.className = `flex items-center gap-3 px-4 py-3 rounded-lg shadow-lg transform transition-all duration-300 translate-y-10 opacity-0 bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border ${isSuccess ? 'border-green-500/20' : 'border-red-500/20'}`;
        toast.innerHTML = `${icon} <span class="text-sm font-medium text-white">${message}</span>`;
        
        container.appendChild(toast);
        setTimeout(() => toast.classList.remove('translate-y-10', 'opacity-0'), 10);
        setTimeout(() => {
            toast.classList.add('translate-y-10', 'opacity-0');
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    }

    function updateQty(itemId, change) {
        const qtyEl = document.getElementById(`qty-${itemId}`);
        let currentQty = parseInt(qtyEl.textContent);
        let newQty = currentQty + change;
        
        if (newQty <= 0) {
            removeItem(itemId);
            return;
        }

        const formData = new FormData();
        formData.append('item_id', itemId);
        formData.append('quantity', newQty);

        fetch('<?= base_url('food/api/cart/update') ?>', {
            method: 'POST',
            headers: {'X-Requested-With': 'XMLHttpRequest'},
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                qtyEl.textContent = newQty;
                document.getElementById(`subtotal-${itemId}`).textContent = 'Rp ' + data.item_subtotal;
                document.getElementById('summary-total').textContent = 'Rp ' + data.total;
            } else {
                showToast(data.message, false);
                // Reset qty if failed
                if (data.current_qty !== undefined) {
                    qtyEl.textContent = data.current_qty;
                }
            }
        });
    }

    function removeItem(itemId) {
        if(!confirm('Hapus item ini dari keranjang?')) return;
        
        const formData = new FormData();
        formData.append('item_id', itemId);

        fetch('<?= base_url('food/api/cart/remove') ?>', {
            method: 'POST',
            headers: {'X-Requested-With': 'XMLHttpRequest'},
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const row = document.getElementById(`cart-item-${itemId}`);
                row.style.opacity = '0';
                row.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    row.remove();
                    if (data.cart_count === 0) {
                        window.location.reload(); // Reload to show empty state
                    } else {
                        document.getElementById('summary-count').textContent = data.cart_count; // This counts total qty, but UI says "Total Items" (number of unique items), let's just let it be or calculate row length. Actually row length is better.
                        document.getElementById('summary-count').textContent = document.querySelectorAll('[id^="cart-item-"]').length;
                        document.getElementById('summary-total').textContent = 'Rp ' + data.total;
                    }
                }, 300);
            }
        });
    }

    function clearCart() {
        if(!confirm('Apakah Anda yakin ingin mengosongkan seluruh keranjang Anda?')) return;
        
        fetch('<?= base_url('food/api/cart/clear') ?>', {
            method: 'POST',
            headers: {'X-Requested-With': 'XMLHttpRequest'}
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.reload();
            }
        });
    }
</script>
<?php endif; // end of cinema_mismatch check ?>

<?= $this->endSection() ?>
