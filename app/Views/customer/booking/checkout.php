<?= $this->extend('layouts/customer') ?>
<?= $this->section('content') ?>

<div class="max-w-4xl mx-auto px-4 py-8">
    <div class="flex items-center gap-3 mb-8">
        <a href="<?= base_url('customer/booking/seat-selection/' . $schedule->id) ?>" class="w-10 h-10 rounded-full bg-card flex items-center justify-center text-white hover:bg-zinc-700 transition-colors">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <h1 class="text-2xl font-bold text-white">Checkout</h1>
    </div>

    <?= $this->include('components/alert') ?>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        
        <!-- Left: Details -->
        <div class="md:col-span-2 space-y-6">
            
            <!-- Movie Info -->
            <div class="bg-card border border-zinc-800 rounded-2xl p-6 flex gap-6">
                <?php 
                    $pUrl = $schedule->movie->poster_url;
                ?>
                <?php if(!empty($pUrl)): ?>
                    <?php $posterSrc = filter_var($pUrl, FILTER_VALIDATE_URL) ? $pUrl : base_url('uploads/posters/' . $pUrl); ?>
                    <img src="<?= $posterSrc ?>" alt="Poster" class="w-24 h-36 object-cover rounded-lg shadow-lg">
                <?php else: ?>
                    <div class="w-24 h-36 bg-zinc-900 border border-zinc-800 rounded-lg flex items-center justify-center shadow-lg">
                        <i class="fa-solid fa-film text-3xl text-zinc-700"></i>
                    </div>
                <?php endif; ?>
                <div>
                    <h2 class="text-xl font-bold text-white mb-2"><?= esc($schedule->movie->title) ?></h2>
                    <p class="text-zinc-500 text-sm mb-1"><i class="fa-solid fa-location-dot w-5"></i> <?= esc($schedule->cinema->name) ?></p>
                    <p class="text-zinc-500 text-sm mb-1"><i class="fa-solid fa-door-open w-5"></i> <?= esc($schedule->studio->name) ?></p>
                    <p class="text-zinc-500 text-sm mb-1"><i class="fa-solid fa-calendar-days w-5"></i> <?= date('D, d M Y', strtotime($schedule->show_date)) ?></p>
                    <p class="text-zinc-500 text-sm"><i class="fa-solid fa-clock w-5"></i> <?= date('H:i', strtotime($schedule->start_time)) ?> WIB</p>
                </div>
            </div>

            <!-- Seats Info -->
            <div class="bg-card border border-zinc-800 rounded-2xl p-6">
                <h3 class="font-bold text-white mb-4 border-b border-zinc-800 pb-3">Kursi Dipilih</h3>
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
                    <?php foreach($selectedSeats as $seat): ?>
                        <div class="bg-card border border-zinc-700 rounded-lg p-3 text-center">
                            <span class="block text-xl font-bold text-white"><?= esc($seat->seat_row . $seat->seat_number) ?></span>
                            <span class="text-[10px] uppercase tracking-wider text-zinc-600"><?= esc($seat->type) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- F&B Menu -->
            <?php if(!empty($foodItems)): ?>
            <div class="bg-card border border-zinc-800 rounded-2xl p-6">
                <h3 class="font-bold text-white mb-4 border-b border-zinc-800 pb-3">Makanan & Minuman (Opsional)</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <?php foreach($foodItems as $item): ?>
                        <div class="bg-zinc-900 border border-zinc-800 rounded-xl p-4 flex gap-4 items-center">
                            <img src="<?= base_url('uploads/food_items/' . $item->image) ?>" onerror="this.src='https://placehold.co/100x100/18181b/ffffff?text=F%26B'" class="w-16 h-16 object-cover rounded-lg">
                            <div class="flex-1">
                                <h4 class="text-white font-bold text-sm mb-1"><?= esc($item->name) ?></h4>
                                <p class="text-primary text-xs font-bold mb-2">Rp <?= number_format($item->price, 0, ',', '.') ?></p>
                                <div class="flex items-center gap-3">
                                    <button type="button" class="btn-decrease-food w-6 h-6 rounded bg-zinc-800 hover:bg-zinc-700 text-white flex items-center justify-center transition-colors" data-id="<?= $item->id ?>" data-price="<?= $item->price ?>">
                                        <i class="fa-solid fa-minus text-[10px]"></i>
                                    </button>
                                    <span class="text-white text-sm font-bold food-qty" id="qty-<?= $item->id ?>">0</span>
                                    <button type="button" class="btn-increase-food w-6 h-6 rounded bg-zinc-800 hover:bg-zinc-700 text-white flex items-center justify-center transition-colors" data-id="<?= $item->id ?>" data-price="<?= $item->price ?>" data-stock="<?= $item->stock ?>">
                                        <i class="fa-solid fa-plus text-[10px]"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

        </div>

        <!-- Right: Payment Summary -->
        <div class="space-y-6">
            <div class="bg-card border border-zinc-800 rounded-2xl p-6">
                <h3 class="font-bold text-white mb-4 border-b border-zinc-800 pb-3">Ringkasan Pembayaran</h3>
                
                <div class="space-y-3 mb-6">
                    <div class="flex justify-between text-sm">
                        <span class="text-zinc-500">Harga Tiket</span>
                        <span class="text-white">Rp <?= number_format($schedule->price, 0, ',', '.') ?> x <?= $totalTickets ?></span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-zinc-500">Total Tiket</span>
                        <span class="text-white font-medium">Rp <?= number_format($totalPrice, 0, ',', '.') ?></span>
                    </div>

                    <!-- F&B Summary -->
                    <div id="fb-summary-row" class="flex justify-between text-sm hidden">
                        <span class="text-zinc-500">Makanan & Minuman</span>
                        <span class="text-white font-medium">Rp <span id="fb-total-price">0</span></span>
                    </div>
                    <!-- Delivery Fee -->
                    <div id="delivery-fee-row" class="flex justify-between text-sm hidden">
                        <span class="text-zinc-500">Ongkos Kirim ke Kursi</span>
                        <span class="text-white font-medium">Rp <span id="delivery-fee-price">5.000</span></span>
                    </div>
                    
                    <div id="discount-row" class="flex justify-between text-sm hidden text-green-400">
                        <span>Diskon Voucer</span>
                        <span>- Rp <span id="discount-amount">0</span></span>
                    </div>
                </div>

                <!-- Voucher Form -->
                <div class="mb-6 pb-6 border-b border-zinc-800">
                    <label class="block text-xs font-medium text-zinc-500 mb-2">Punya Kode Promo?</label>
                    <div class="flex gap-2">
                        <input type="text" id="voucher-input" placeholder="Masukkan kode..." class="w-full px-3 py-2 bg-card border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:border-primary uppercase">
                        <button type="button" id="btn-apply-voucher" class="bg-card hover:bg-zinc-700 text-white px-4 py-2 rounded-lg text-sm transition-colors border border-zinc-700">Terapkan</button>
                    </div>
                    <p id="voucher-msg" class="text-xs mt-2 hidden"></p>
                </div>

                <div class="flex justify-between items-center mb-8">
                    <span class="text-zinc-400 font-bold">Total Pembayaran</span>
                    <span class="text-primary font-bold text-2xl">Rp <span id="final-price"><?= number_format($totalPrice, 0, ',', '.') ?></span></span>
                </div>

                    <form action="<?= base_url('customer/booking/process') ?>" method="POST" id="process-form">
                    <?= csrf_field() ?>
                    <input type="hidden" name="schedule_id" value="<?= $schedule->id ?>">
                    <?php foreach($selectedSeats as $s): ?>
                        <input type="hidden" name="seat_ids[]" value="<?= $s->id ?>">
                    <?php endforeach; ?>
                    <input type="hidden" name="voucher_code" id="input-voucher-code" value="">
                    
                    <!-- F&B Inputs container -->
                    <div id="food-inputs-container"></div>

                    <button type="button" id="btn-submit-booking" class="w-full bg-primary hover:bg-red-700 text-white font-bold py-3 px-4 rounded-xl shadow-[0_5px_15px_rgba(229,9,20,0.3)] transition-all">
                        Bayar Sekarang
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    const basePrice = <?= $totalPrice ?>;

    let currentVoucherDiscount = 0;

    $('#btn-apply-voucher').click(function() {
        const code = $('#voucher-input').val().trim();
        const msgEl = $('#voucher-msg');
        
        if (!code) return;

        // Reset
        msgEl.removeClass('text-green-400 text-red-400').addClass('text-zinc-500').text('Memeriksa...').show();
        
        $.ajax({
            url: '<?= base_url('customer/booking/api-check-voucher') ?>',
            type: 'POST',
            data: {
                code: code,
                amount: basePrice,
                '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
            },
            success: function(res) {
                if(res.success) {
                    msgEl.removeClass('text-zinc-500 text-red-400').addClass('text-green-400').text('Voucer berhasil digunakan!');
                    
                    const disc = res.data.discount_amount;
                    
                    // Store discount amount and update display
                    currentVoucherDiscount = disc;
                    $('#discount-amount').text(disc.toLocaleString('id-ID'));
                    $('#discount-row').removeClass('hidden');
                    $('#input-voucher-code').val(code);
                    $('#voucher-input').prop('readonly', true).addClass('bg-card text-zinc-600');
                    $('#btn-apply-voucher').prop('disabled', true).addClass('opacity-50');
                    
                    // Recalculate total including F&B and delivery fee
                    calculateTotal();
                } else {
                    msgEl.removeClass('text-zinc-500 text-green-400').addClass('text-red-400').text(res.message);
                    resetVoucher();
                }
            },
            error: function() {
                msgEl.removeClass('text-zinc-500 text-green-400').addClass('text-red-400').text('Gagal memeriksa voucer.');
                resetVoucher();
            }
        });
    });

    function resetVoucher() {
        currentVoucherDiscount = 0;
        $('#discount-row').addClass('hidden');
        $('#discount-amount').text('0');
        $('#input-voucher-code').val('');
        calculateTotal();
    }

    let foodItems = {};
    let deliveryFee = 5000;

    $('.btn-increase-food').click(function() {
        let id = $(this).data('id');
        let price = parseFloat($(this).data('price'));
        let stock = parseInt($(this).data('stock'));
        
        let currentQty = foodItems[id] ? foodItems[id].qty : 0;
        if (currentQty >= stock) {
            alert('Stok tidak mencukupi.');
            return;
        }
        
        currentQty++;
        foodItems[id] = { qty: currentQty, price: price };
        $('#qty-' + id).text(currentQty);
        updateFoodInputs();
        calculateTotal();
    });

    $('.btn-decrease-food').click(function() {
        let id = $(this).data('id');
        let price = parseFloat($(this).data('price'));
        
        let currentQty = foodItems[id] ? foodItems[id].qty : 0;
        if (currentQty > 0) {
            currentQty--;
            if (currentQty === 0) {
                delete foodItems[id];
            } else {
                foodItems[id] = { qty: currentQty, price: price };
            }
            $('#qty-' + id).text(currentQty);
            updateFoodInputs();
            calculateTotal();
        }
    });

    function updateFoodInputs() {
        let container = $('#food-inputs-container');
        container.empty();
        for (const [id, item] of Object.entries(foodItems)) {
            container.append(`<input type="hidden" name="food_items[${id}]" value="${item.qty}">`);
        }
    }

    function calculateTotal() {
        let fbTotal = 0;
        let totalItems = 0;
        for (const [id, item] of Object.entries(foodItems)) {
            fbTotal += (item.price * item.qty);
            totalItems += item.qty;
        }

        let currentDeliveryFee = 0;
        
        if (totalItems > 0) {
            $('#fb-summary-row').removeClass('hidden');
            $('#fb-total-price').text(fbTotal.toLocaleString('id-ID'));
            $('#delivery-fee-row').removeClass('hidden');
            currentDeliveryFee = deliveryFee;
        } else {
            $('#fb-summary-row').addClass('hidden');
            $('#delivery-fee-row').addClass('hidden');
        }

        let total = basePrice + fbTotal + currentDeliveryFee - currentVoucherDiscount;
        $('#final-price').text(total.toLocaleString('id-ID'));
    }

    $('#btn-submit-booking').click(function(e) {
        e.preventDefault();
        
        Swal.fire({
            title: 'Konfirmasi Pesanan?',
            text: "Apakah Anda yakin ingin melanjutkan ke pembayaran?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#E50914',
            cancelButtonColor: '#27272a',
            confirmButtonText: 'Ya, Bayar Sekarang!',
            cancelButtonText: 'Batal',
            background: '#1e1e1e',
            color: '#fff'
        }).then((result) => {
            if (result.isConfirmed) {
                $('#process-form').submit();
            }
        });
    });
</script>
<?= $this->endSection() ?>
