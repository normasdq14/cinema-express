<?= $this->extend('layouts/cashier') ?>

<?= $this->section('title') ?>
Cashier POS
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="flex flex-col lg:flex-row gap-6 h-[calc(100vh-6rem)]">
    <!-- Left Area: Selection (Movies, Seats, Food) -->
    <div class="flex-1 flex flex-col gap-6 bg-card/50 border border-zinc-800/50 rounded-2xl p-6 overflow-y-auto">
        
        <!-- Header -->
        <div class="flex items-center justify-between mb-2">
            <div class="flex items-center gap-3">
                <h1 class="text-2xl font-bold text-white tracking-tight">Point of Sales</h1>
            </div>
            <div class="flex gap-2">
                <button class="px-4 py-2 bg-card hover:bg-card text-white rounded-lg text-sm font-medium transition-colors" id="btnTabTickets">Tickets</button>
                <button class="px-4 py-2 bg-card hover:bg-card text-white rounded-lg text-sm font-medium transition-colors" id="btnTabFood">Food & Beverage</button>
            </div>
        </div>

        <!-- Ticket Selection Section -->
        <div id="sectionTickets" class="flex flex-col gap-4">
            <!-- Filter Cinema -->
            <form action="<?= base_url('admin/cashier/pos') ?>" method="GET" class="flex gap-2" id="filterForm">
                <select name="cinema_id" class="flex-1 bg-card border-zinc-700 text-white rounded-xl px-4 py-3 focus:border-primary focus:ring-primary" onchange="document.getElementById('filterForm').submit()">
                    <option value="">All Cinemas</option>
                    <?php foreach ($cinemas as $c): ?>
                        <option value="<?= $c->id ?>" <?= $cinemaId == $c->id ? 'selected' : '' ?>><?= esc($c->name) ?></option>
                    <?php endforeach; ?>
                </select>
            </form>

            <!-- Schedules Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                <?php if (empty($schedules)): ?>
                    <div class="col-span-full py-12 text-center text-zinc-600">
                        <i class="fa-solid fa-calendar-xmark text-4xl mb-3"></i>
                        <p>No schedules found for today.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($schedules as $schedule): ?>
                    <?php 
                        $isPassed = strtotime($schedule->show_date . ' ' . $schedule->start_time) < time();
                    ?>
                    <div class="bg-card/50 border border-zinc-700/50 rounded-xl p-4 transition-colors <?= $isPassed ? 'opacity-50 cursor-not-allowed' : 'hover:bg-card cursor-pointer schedule-card' ?>" <?= $isPassed ? '' : 'data-id="' . $schedule->id . '"' ?>>
                        <div class="flex justify-between items-start mb-2">
                            <h3 class="text-white font-bold line-clamp-1"><?= esc($schedule->movie_title) ?></h3>
                            <span class="bg-primary/20 text-primary text-xs font-bold px-2 py-1 rounded-md">
                                Rp <?= number_format($schedule->price, 0, ',', '.') ?>
                            </span>
                        </div>
                        <div class="text-zinc-600 text-sm flex items-center gap-2 mb-1">
                            <i class="fa-solid fa-film w-4"></i> <?= esc($schedule->cinema_name) ?> • <?= esc($schedule->studio_name) ?>
                        </div>
                        <div class="text-zinc-600 text-sm flex items-center gap-2">
                            <i class="fa-solid fa-clock w-4"></i> <?= date('H:i', strtotime($schedule->start_time)) ?> - <?= date('H:i', strtotime($schedule->end_time)) ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            
            <!-- Seat Selection Area (Loaded via AJAX) -->
            <div id="seatSelectionArea" class="hidden mt-6 border-t border-zinc-800/50 pt-6">
                <!-- Loaded dynamically -->
            </div>
        </div>

        <!-- Food Selection Section -->
        <div id="sectionFood" class="hidden flex-col gap-4">
            <h2 class="text-white font-bold text-lg mb-2">Food & Beverage</h2>
            <div class="text-zinc-600 text-center py-12">
                <i class="fa-solid fa-burger text-4xl mb-3"></i>
                <p>Menu loading...</p>
            </div>
        </div>

    </div>

    <!-- Right Area: Cart & Checkout -->
    <div class="w-full lg:w-[400px] flex flex-col gap-4 bg-card/50 border border-zinc-800/50 rounded-2xl p-6">
        <h2 class="text-xl font-bold text-white tracking-tight flex items-center gap-2">
            <i class="fa-solid fa-cart-shopping"></i> Transaction Cart
        </h2>

        <!-- Customer Info -->
        <div class="bg-card/50 p-3 rounded-xl border border-zinc-700/50 flex justify-between items-center">
            <div class="w-full">
                <p class="text-zinc-600 text-xs mb-1">Customer Name</p>
                <input type="text" id="inputCustomerName" value="Walk In (Guest)" class="w-full bg-transparent text-white font-medium text-sm focus:outline-none border-b border-zinc-700 focus:border-primary transition-colors pb-1 placeholder-zinc-500" placeholder="Enter customer name...">
            </div>
        </div>

        <div class="flex-1 overflow-y-auto pr-2 space-y-4">
            <!-- Tickets in Cart -->
            <div id="cartTickets">
                <h3 class="text-white font-medium text-sm mb-2 border-b border-zinc-800 pb-1">Tickets</h3>
                <div class="text-zinc-600 text-xs text-center py-2">No tickets selected</div>
            </div>

            <!-- F&B in Cart -->
            <div id="cartFood">
                <h3 class="text-white font-medium text-sm mb-2 border-b border-zinc-800 pb-1">Food & Beverage</h3>
                <div class="text-zinc-600 text-xs text-center py-2">No items selected</div>
            </div>
        </div>

        <!-- Totals & Payment -->
        <div class="border-t border-zinc-800 pt-4 mt-auto">
            <div class="flex justify-between text-zinc-600 text-sm mb-2">
                <span>Subtotal</span>
                <span id="displaySubtotal">Rp 0</span>
            </div>
            <div class="flex justify-between text-white font-bold text-lg mb-4">
                <span>Grand Total</span>
                <span id="displayGrandTotal">Rp 0</span>
            </div>

            <button onclick="processCheckout()" class="w-full bg-primary hover:bg-red-700 text-black font-bold py-3.5 rounded-xl transition-all shadow-lg shadow-primary/20 flex items-center justify-center gap-2">
                <i class="fa-solid fa-money-check-dollar"></i> Process Payment
            </button>
        </div>
    </div>
    <!-- Payment Modal -->
    <div id="paymentModal" class="fixed inset-0 bg-black/80 flex items-center justify-center z-50 hidden opacity-0 transition-opacity">
        <div class="bg-card border border-zinc-800 rounded-2xl p-6 w-full max-w-sm transform scale-95 transition-transform">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-bold text-white"><i class="fa-solid fa-money-bill-wave text-primary mr-2"></i> Payment</h3>
                <button type="button" onclick="closePaymentModal()" class="text-zinc-600 hover:text-white transition-colors">
                    <i class="fa-solid fa-times text-xl"></i>
                </button>
            </div>
            
            <div class="space-y-4">
                <div>
                    <p class="text-zinc-600 text-sm mb-1">Total Amount</p>
                    <p class="text-3xl font-bold text-white" id="modalTotalAmount">Rp 0</p>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-zinc-500 mb-1.5">Amount Paid (Cash)</label>
                    <input type="text" id="inputAmountPaid" class="w-full px-4 py-3 bg-zinc-950 border border-zinc-700 text-white text-lg rounded-xl focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary placeholder-zinc-600" placeholder="0">
                    <p id="paymentErrorMsg" class="text-red-500 text-sm mt-1 hidden"></p>
                </div>
                
                <div class="pt-4 flex gap-3">
                    <button type="button" onclick="closePaymentModal()" class="flex-1 bg-card hover:bg-card text-white font-bold py-3 rounded-xl transition-colors">
                        Cancel
                    </button>
                    <button type="button" onclick="submitPayment()" id="btnSubmitPayment" class="flex-1 bg-primary hover:bg-red-700 text-white font-bold py-3 rounded-xl shadow-lg shadow-primary/20 transition-all">
                        Pay
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Custom Alert Modal -->
    <div id="customAlertModal" class="fixed inset-0 bg-black/80 flex items-center justify-center z-[60] hidden opacity-0 transition-opacity">
        <div class="bg-card border border-zinc-800 rounded-2xl p-6 w-full max-w-sm transform scale-95 transition-transform text-center">
            <div id="alertIconContainer" class="mb-4">
                <!-- Icon injected here -->
            </div>
            <h3 id="alertTitle" class="text-xl font-bold text-white mb-2">Alert</h3>
            <p id="alertMessage" class="text-zinc-600 mb-6">Message goes here.</p>
            <button type="button" id="btnAlertOk" class="w-full bg-primary hover:bg-red-700 text-black font-bold py-3 rounded-xl transition-all">
                OK
            </button>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // --- State Management ---
    let posState = <?= json_encode($posSession ?? []) ?>;
    if(!posState || !posState.customer) {
        posState = { ticket_cart: {seats:[]}, food_cart: {items:{}}, totals: {subtotal:0, grand_total:0} };
    } else {
        if(Array.isArray(posState.food_cart.items)) {
            // PHP empty arrays [] are JSON encoded as Arrays, but JS needs an Object {} for items map
            let newObj = {};
            posState.food_cart.items.forEach((val, idx) => { if(val) newObj[idx] = val; });
            posState.food_cart.items = newObj;
        }
    }

    let currentSchedulePrice = 0;
    
    // UI Elements
    const seatArea = document.getElementById('seatSelectionArea');
    const btnTabTickets = document.getElementById('btnTabTickets');
    const btnTabFood = document.getElementById('btnTabFood');
    const sectionTickets = document.getElementById('sectionTickets');
    const sectionFood = document.getElementById('sectionFood');

    // --- Tab Logic ---
    btnTabTickets.addEventListener('click', () => {
        sectionTickets.classList.remove('hidden'); sectionTickets.classList.add('flex');
        sectionFood.classList.add('hidden'); sectionFood.classList.remove('flex');
        btnTabTickets.className = 'px-4 py-2 bg-primary text-black rounded-lg text-sm font-bold shadow-lg shadow-primary/20';
        btnTabFood.className = 'px-4 py-2 bg-card hover:bg-card text-white rounded-lg text-sm font-medium transition-colors';
    });
    btnTabFood.addEventListener('click', () => {
        sectionFood.classList.remove('hidden'); sectionFood.classList.add('flex');
        sectionTickets.classList.add('hidden'); sectionTickets.classList.remove('flex');
        btnTabFood.className = 'px-4 py-2 bg-primary text-black rounded-lg text-sm font-bold shadow-lg shadow-primary/20';
        btnTabTickets.className = 'px-4 py-2 bg-card hover:bg-card text-white rounded-lg text-sm font-medium transition-colors';
        loadFoodMenu();
    });

    // --- Ticket Selection Logic ---
    document.querySelectorAll('.schedule-card').forEach(card => {
        card.addEventListener('click', function() {
            // Deselect others
            document.querySelectorAll('.schedule-card').forEach(c => c.classList.remove('border-primary', 'bg-card/80'));
            this.classList.add('border-primary', 'bg-card/80');

            const scheduleId = this.dataset.id;
            posState.ticket_cart.schedule_id = scheduleId;
            posState.ticket_cart.seats = []; // Reset seats on schedule change
            
            // Extract price from text for calculations
            const priceText = this.querySelector('span').innerText.replace(/\D/g, '');
            currentSchedulePrice = parseInt(priceText) || 0;

            loadSeatMap(scheduleId);
        });
    });

    function loadSeatMap(scheduleId) {
        seatArea.classList.remove('hidden');
        seatArea.innerHTML = '<div class="text-center text-zinc-600 py-10"><i class="fa-solid fa-spinner fa-spin text-3xl"></i><p class="mt-2">Loading seats...</p></div>';
        
        fetch(`<?= base_url('admin/cashier/seat-selection/') ?>${scheduleId}`)
            .then(res => res.text())
            .then(html => {
                seatArea.innerHTML = html;
                attachSeatListeners();
                renderCart();
            });
    }

    function attachSeatListeners() {
        document.querySelectorAll('.pos-seat-selectable').forEach(seat => {
            // Restore selection state if any
            if(posState.ticket_cart.seats.includes(seat.dataset.id)) {
                seat.classList.replace('bg-card', 'bg-primary');
                seat.classList.replace('text-zinc-500', 'text-black');
            }

            seat.addEventListener('click', function() {
                const id = this.dataset.id;
                const label = this.dataset.label;
                
                const idx = posState.ticket_cart.seats.indexOf(id);
                if (idx > -1) {
                    posState.ticket_cart.seats.splice(idx, 1);
                    this.classList.replace('bg-primary', 'bg-card');
                    this.classList.replace('text-black', 'text-zinc-500');
                } else {
                    posState.ticket_cart.seats.push(id);
                    this.classList.replace('bg-card', 'bg-primary');
                    this.classList.replace('text-zinc-500', 'text-black');
                }
                renderCart();
            });
        });
    }

    // --- Cart & Checkout Logic ---
    function renderCart() {
        const cartTickets = document.getElementById('cartTickets');
        let subtotal = 0;

        // Tickets
        if(posState.ticket_cart.seats.length > 0) {
            let tHtml = `<h3 class="text-white font-medium text-sm mb-2 border-b border-zinc-800 pb-1 flex justify-between"><span>Tickets</span><span class="text-xs bg-primary/20 text-primary px-1.5 rounded">${posState.ticket_cart.seats.length}</span></h3>`;
            tHtml += `<div class="text-sm text-zinc-500 mb-1">Seats: ${posState.ticket_cart.seats.length} selected</div>`;
            const ticketsTotal = posState.ticket_cart.seats.length * currentSchedulePrice;
            subtotal += ticketsTotal;
            tHtml += `<div class="text-sm font-bold text-white text-right">Rp ${ticketsTotal.toLocaleString('id-ID')}</div>`;
            cartTickets.innerHTML = tHtml;
        } else {
            cartTickets.innerHTML = `<h3 class="text-white font-medium text-sm mb-2 border-b border-zinc-800 pb-1">Tickets</h3><div class="text-zinc-600 text-xs text-center py-2">No tickets selected</div>`;
        }

        // Food
        const cartFood = document.getElementById('cartFood');
        let foodKeys = Object.keys(posState.food_cart.items);
        if(foodKeys.length > 0) {
            let fHtml = `<h3 class="text-white font-medium text-sm mb-2 border-b border-zinc-800 pb-1 flex justify-between"><span>F&B</span><span class="text-xs bg-primary/20 text-primary px-1.5 rounded">${foodKeys.length} items</span></h3>`;
            
            for(const key of foodKeys) {
                const item = posState.food_cart.items[key];
                const itemSub = item.qty * item.price;
                subtotal += itemSub;
                fHtml += `
                    <div class="flex justify-between items-center mb-2">
                        <div class="text-sm text-zinc-500">
                            ${item.qty}x ${item.name}
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-sm font-bold text-white">Rp ${itemSub.toLocaleString('id-ID')}</span>
                            <button onclick="removeFood(${key})" class="text-red-500 hover:text-red-400 text-xs"><i class="fa-solid fa-trash"></i></button>
                        </div>
                    </div>
                `;
            }
            cartFood.innerHTML = fHtml;
        } else {
            cartFood.innerHTML = `<h3 class="text-white font-medium text-sm mb-2 border-b border-zinc-800 pb-1">Food & Beverage</h3><div class="text-zinc-600 text-xs text-center py-2">No items selected</div>`;
        }

        posState.totals.subtotal = subtotal;
        posState.totals.grand_total = subtotal;

        document.getElementById('displaySubtotal').innerText = 'Rp ' + subtotal.toLocaleString('id-ID');
        document.getElementById('displayGrandTotal').innerText = 'Rp ' + posState.totals.grand_total.toLocaleString('id-ID');
    }

    // --- Food Menu Loader ---
    let foodMenuLoaded = false;
    function loadFoodMenu() {
        if (foodMenuLoaded) return;
        
        const cinemaId = document.querySelector('select[name="cinema_id"]').value;
        if (!cinemaId) {
            sectionFood.innerHTML = '<div class="text-center text-zinc-600 py-10"><i class="fa-solid fa-triangle-exclamation text-3xl mb-3 text-yellow-500"></i><p>Please select a cinema first.</p></div>';
            return;
        }

        sectionFood.innerHTML = '<div class="text-center text-zinc-600 py-10"><i class="fa-solid fa-spinner fa-spin text-3xl"></i><p class="mt-2">Loading menu...</p></div>';
        
        fetch('<?= base_url('admin/cashier/food-menu') ?>?cinema_id=' + cinemaId)
            .then(res => res.text())
            .then(html => {
                sectionFood.innerHTML = html;
                foodMenuLoaded = true;
            });
    }

    // Global func for food clicks
    window.addFoodToCart = function(id, name, price) {
        if (!posState.food_cart.items[id]) {
            posState.food_cart.items[id] = { name: name, price: price, qty: 1 };
        } else {
            posState.food_cart.items[id].qty++;
        }
        renderCart();
    };

    window.removeFood = function(id) {
        if (posState.food_cart.items[id]) {
            delete posState.food_cart.items[id];
        }
        renderCart();
    };

    // --- Checkout Logic ---
    function openPaymentModal() {
        if(posState.ticket_cart.seats.length === 0 && Object.keys(posState.food_cart.items).length === 0) {
            showCustomAlert('Cart Empty', 'Please select at least one ticket or food item.', 'warning');
            return;
        }

        const modal = document.getElementById('paymentModal');
        document.getElementById('modalTotalAmount').innerText = 'Rp ' + posState.totals.grand_total.toLocaleString('id-ID');
        
        const inputAmount = document.getElementById('inputAmountPaid');
        inputAmount.value = posState.totals.grand_total;
        
        // Auto format the value
        inputAmount.addEventListener('input', function(e) {
            let val = this.value.replace(/\D/g, '');
            if(val !== '') {
                this.value = parseInt(val).toLocaleString('id-ID');
            } else {
                this.value = '';
            }
        });
        // Trigger initial formatting
        inputAmount.dispatchEvent(new Event('input'));

        document.getElementById('paymentErrorMsg').classList.add('hidden');
        
        modal.classList.remove('hidden');
        setTimeout(() => {
            modal.classList.remove('opacity-0');
            modal.querySelector('div').classList.remove('scale-95');
            inputAmount.focus();
            inputAmount.select();
        }, 10);
    }

    function closePaymentModal() {
        const modal = document.getElementById('paymentModal');
        modal.classList.add('opacity-0');
        modal.querySelector('div').classList.add('scale-95');
        setTimeout(() => {
            modal.classList.add('hidden');
        }, 300);
    }

    function processCheckout() {
        openPaymentModal();
    }

    function submitPayment() {
        let rawAmount = document.getElementById('inputAmountPaid').value;
        let amountPaid = parseFloat(rawAmount.replace(/\D/g, ''));
        
        if (isNaN(amountPaid) || amountPaid < posState.totals.grand_total) {
            const errorMsg = document.getElementById('paymentErrorMsg');
            errorMsg.innerText = "Insufficient payment amount!";
            errorMsg.classList.remove('hidden');
            return;
        }

        // Lock button
        const btn = document.getElementById('btnSubmitPayment');
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Processing...';
        btn.disabled = true;

        const formData = new FormData();
        formData.append('payment_method', 'cash');
        formData.append('amount_paid', amountPaid);
        formData.append('client_state', JSON.stringify(posState));
        formData.append('cinema_id', document.querySelector('select[name="cinema_id"]').value);

        fetch('<?= base_url('admin/cashier/process-checkout') ?>', {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(res => res.json())
        .then(res => {
            if(res.success) {
                let msg = `Change: Rp ${res.data.change_amount.toLocaleString('id-ID')}`;
                
                let modalHtml = `
                    <div class="mb-6"><i class="fa-solid fa-circle-check text-5xl text-green-500"></i></div>
                    <h3 class="text-xl font-bold text-white mb-2">Transaction Success!</h3>
                    <p class="text-zinc-600 mb-6">${msg}</p>
                    <div class="flex flex-col gap-3">
                        <a href="${res.receipt_url}" target="_blank" class="w-full bg-card hover:bg-card text-white font-bold py-3 rounded-xl transition-all">
                            <i class="fa-solid fa-receipt"></i> Print Receipt
                        </a>
                `;
                
                if(res.ticket_url) {
                    modalHtml += `
                        <a href="${res.ticket_url}" target="_blank" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-xl transition-all">
                            <i class="fa-solid fa-ticket"></i> Print Tickets
                        </a>
                    `;
                }
                
                modalHtml += `
                        <button type="button" onclick="window.location.reload()" class="w-full bg-primary hover:bg-red-700 text-black font-bold py-3 rounded-xl transition-all">
                            <i class="fa-solid fa-rotate-right"></i> New Transaction
                        </button>
                    </div>
                `;
                
                const alertModal = document.getElementById('customAlertModal');
                const innerDiv = alertModal.querySelector('div');
                innerDiv.innerHTML = modalHtml;
                
                alertModal.classList.remove('hidden');
                setTimeout(() => {
                    alertModal.classList.remove('opacity-0');
                    innerDiv.classList.remove('scale-95');
                }, 10);
            } else {
                showCustomAlert('Payment Error', res.message, 'error');
                btn.innerHTML = 'Pay';
                btn.disabled = false;
            }
        }).catch(err => {
            showCustomAlert('Error', 'An error occurred during payment processing.', 'error');
            btn.innerHTML = 'Pay';
            btn.disabled = false;
        });
    }

    // --- Custom Alert Logic ---
    let alertCallback = null;
    function showCustomAlert(title, message, type = 'warning', callback = null) {
        const modal = document.getElementById('customAlertModal');
        const iconContainer = document.getElementById('alertIconContainer');
        const titleEl = document.getElementById('alertTitle');
        const msgEl = document.getElementById('alertMessage');
        const btnOk = document.getElementById('btnAlertOk');

        alertCallback = callback;
        titleEl.innerText = title;
        msgEl.innerHTML = message.replace(/\n/g, '<br>');

        if (type === 'success') {
            iconContainer.innerHTML = '<i class="fa-solid fa-circle-check text-5xl text-green-500"></i>';
            btnOk.className = 'w-full bg-green-500 hover:bg-green-600 text-white font-bold py-3 rounded-xl transition-all';
        } else if (type === 'error') {
            iconContainer.innerHTML = '<i class="fa-solid fa-circle-xmark text-5xl text-red-500"></i>';
            btnOk.className = 'w-full bg-red-500 hover:opacity-90 text-white font-bold py-3 rounded-xl transition-all';
        } else {
            iconContainer.innerHTML = '<i class="fa-solid fa-triangle-exclamation text-5xl text-yellow-500"></i>';
            btnOk.className = 'w-full bg-yellow-500 hover:bg-yellow-600 text-black font-bold py-3 rounded-xl transition-all';
        }

        btnOk.onclick = function() {
            closeCustomAlert();
            if (alertCallback) alertCallback();
        };

        modal.classList.remove('hidden');
        setTimeout(() => {
            modal.classList.remove('opacity-0');
            modal.querySelector('div').classList.remove('scale-95');
            btnOk.focus();
        }, 10);
    }

    function closeCustomAlert() {
        const modal = document.getElementById('customAlertModal');
        modal.classList.add('opacity-0');
        modal.querySelector('div').classList.add('scale-95');
        setTimeout(() => {
            modal.classList.add('hidden');
        }, 300);
    }

    // Initialize
    btnTabTickets.click();
</script>
<?= $this->endSection() ?>
