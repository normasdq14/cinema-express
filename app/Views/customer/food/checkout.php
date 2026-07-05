<?= $this->extend('layouts/customer') ?>
<?= $this->section('content') ?>

<div class="container mx-auto px-4 py-8 max-w-4xl">
    <div class="flex items-center gap-4 mb-8">
        <a href="<?= base_url('food/cart') ?>" class="w-10 h-10 rounded-full bg-card hover:bg-card text-white flex items-center justify-center transition-colors">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <h1 class="text-3xl font-bold text-white">Checkout F&B</h1>
    </div>
<form action="<?= base_url('food/checkout/process') ?>" method="POST">
        <?= csrf_field() ?>
        <div class="flex flex-col lg:flex-row gap-8">
            
            <div class="lg:w-2/3 space-y-6">
                <!-- Order Review -->
                <div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-2xl p-6">
                    <h2 class="text-xl font-bold text-white mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-clipboard-list text-primary"></i> Rincian Pesanan
                    </h2>
                    
                    <div class="space-y-4">
                        <?php foreach ($cartItems as $item): ?>
                            <div class="flex items-center justify-between py-3 border-b border-zinc-800/50 last:border-0 last:pb-0">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded border border-zinc-700 overflow-hidden bg-card">
                                        <?php if ($item['item']->image): ?>
                                            <img src="<?= base_url('uploads/food_items/' . $item['item']->image) ?>" class="w-full h-full object-cover">
                                        <?php else: ?>
                                            <div class="w-full h-full flex items-center justify-center text-zinc-600"><i class="fa-solid fa-image"></i></div>
                                        <?php endif; ?>
                                    </div>
                                    <div>
                                        <div class="text-white font-medium"><?= esc($item['item']->name) ?></div>
                                        <div class="text-xs text-zinc-600">Qty: <?= $item['quantity'] ?></div>
                                    </div>
                                </div>
                                <div class="font-bold text-white">
                                    Rp <?= number_format($item['subtotal'], 0, ',', '.') ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Pickup Method -->
                <div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-2xl p-6">
                    <h2 class="text-xl font-bold text-white mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-truck-fast text-primary"></i> Metode Pengambilan
                    </h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                        <label class="cursor-pointer">
                            <input type="radio" name="pickup_method" id="pickup_counter" value="pickup_counter" class="peer sr-only" checked>
                            <div class="rounded-xl border border-zinc-700 bg-card p-4 peer-checked:border-primary peer-checked:bg-primary/10 transition-all text-center">
                                <div class="text-2xl mb-2 text-white"><i class="fa-solid fa-store"></i></div>
                                <div class="font-bold text-white mb-1">Ambil di Kasir</div>
                                <div class="text-xs text-zinc-600">Gratis • Ambil di kasir</div>
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="pickup_method" id="deliver_to_seat" value="deliver_to_seat" class="peer sr-only">
                            <div class="rounded-xl border border-zinc-700 bg-card p-4 peer-checked:border-primary peer-checked:bg-primary/10 transition-all text-center">
                                <div class="text-2xl mb-2 text-white"><i class="fa-solid fa-couch"></i></div>
                                <div class="font-bold text-white mb-1">Antar ke Kursi</div>
                                <div class="text-xs text-zinc-600">+ Rp <?= number_format($deliveryFee, 0, ',', '.') ?> • Kami antar ke kursi</div>
                            </div>
                        </label>
                    </div>

                    <!-- Deliver To Seat Form -->
                    <div id="delivery-form" class="hidden space-y-4 pt-4 border-t border-zinc-800/50">
                        <div>
                            <label class="block text-sm font-medium text-zinc-600 mb-1">Studio</label>
                            <select name="studio_id" id="studio_id" class="w-full px-4 py-3 bg-card border border-zinc-700 text-white rounded-xl focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary">
                                <option value="">Pilih Studio...</option>
                                <?php foreach($studios as $s): ?>
                                    <option value="<?= $s->id ?>"><?= esc($s->name) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-zinc-600 mb-1">Nomor Kursi</label>
                            <input type="text" name="seat_number" id="seat_number" placeholder="Contoh: A10" class="w-full px-4 py-3 bg-card border border-zinc-700 text-white rounded-xl focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary">
                        </div>
                    </div>
                </div>

                <!-- Notes -->
                <div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-2xl p-6">
                    <h2 class="text-xl font-bold text-white mb-4 flex items-center gap-2">
                        <i class="fa-regular fa-note-sticky text-primary"></i> Catatan Tambahan
                    </h2>
                    <p class="text-sm text-zinc-600 mb-3">Ada permintaan khusus? (mis. sedikit es, ekstra saus)</p>
                    <textarea name="notes" rows="3" class="w-full px-4 py-3 bg-card border border-zinc-700 text-white rounded-xl focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary placeholder-zinc-500 transition-colors resize-none" placeholder="Masukkan catatan Anda di sini..."></textarea>
                </div>
            </div>
            
            <div class="lg:w-1/3">
                <div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-2xl p-6 sticky top-24">
                    <h2 class="text-xl font-bold text-white mb-6">Ringkasan Pembayaran</h2>
                    
                    <div class="space-y-4 mb-6">
                        <div class="flex justify-between items-center text-zinc-600">
                            <span>Subtotal</span>
                            <span class="text-white">Rp <?= number_format($total, 0, ',', '.') ?></span>
                        </div>
                        <div class="flex justify-between items-center text-zinc-600">
                            <span>Biaya Layanan/Antar</span>
                            <span class="text-white" id="delivery-fee-display">Rp 0</span>
                        </div>
                        <div class="border-t border-zinc-800 pt-4 flex justify-between items-center">
                            <span class="text-lg font-bold text-white">Total Pembayaran</span>
                            <span class="text-2xl font-bold text-primary" id="total-payment-display">Rp <?= number_format($total, 0, ',', '.') ?></span>
                        </div>
                    </div>
                    
                    <div class="bg-blue-500/10 border border-blue-500/20 rounded-xl p-4 mb-6">
                        <div class="flex gap-3">
                            <i class="fa-solid fa-shield-halved text-blue-400 mt-1"></i>
                            <p class="text-xs text-blue-300 leading-relaxed">
                                Anda akan diarahkan ke gerbang pembayaran aman kami untuk menyelesaikan transaksi.
                            </p>
                        </div>
                    </div>

                    <button type="submit" class="w-full inline-flex items-center justify-center gap-2 bg-primary hover:bg-red-700 text-white font-bold py-4 rounded-xl transition-all shadow-lg shadow-primary/30 text-lg">
                        <i class="fa-solid fa-lock"></i> Bayar Sekarang
                    </button>
                </div>
            </div>

        </div>
    </form>
</div>

<script>
    const pickupCounterRadio = document.getElementById('pickup_counter');
    const deliverToSeatRadio = document.getElementById('deliver_to_seat');
    const deliveryForm = document.getElementById('delivery-form');
    const deliveryFeeDisplay = document.getElementById('delivery-fee-display');
    const totalPaymentDisplay = document.getElementById('total-payment-display');
    const studioSelect = document.getElementById('studio_id');
    const seatInput = document.getElementById('seat_number');
    
    const subtotal = <?= $total ?>;
    const deliveryFee = <?= $deliveryFee ?>;

    function updateTotal() {
        if (deliverToSeatRadio.checked) {
            deliveryForm.classList.remove('hidden');
            deliveryFeeDisplay.textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(deliveryFee);
            totalPaymentDisplay.textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(subtotal + deliveryFee);
            
            studioSelect.setAttribute('required', 'required');
            seatInput.setAttribute('required', 'required');
        } else {
            deliveryForm.classList.add('hidden');
            deliveryFeeDisplay.textContent = 'Rp 0';
            totalPaymentDisplay.textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(subtotal);
            
            studioSelect.removeAttribute('required');
            seatInput.removeAttribute('required');
        }
    }

    pickupCounterRadio.addEventListener('change', updateTotal);
    deliverToSeatRadio.addEventListener('change', updateTotal);
    
    // Initial call
    updateTotal();
</script>

<?= $this->endSection() ?>
