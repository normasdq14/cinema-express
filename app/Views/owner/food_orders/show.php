<?= $this->extend('layouts/owner') ?>
<?= $this->section('content') ?>

<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-white">Order Details <span class="text-primary">#<?= esc($order->order_number) ?></span></h1>
        <nav class="text-sm text-zinc-600 mt-1">
            <i class="fa-solid fa-house mr-1"></i>
            <a href="<?= base_url('owner/dashboard') ?>" class="hover:text-white">Dashboard</a>
            <i class="fa-solid fa-chevron-right text-xs mx-2"></i>
            <a href="<?= base_url('owner/food-orders') ?>" class="hover:text-white">Food Orders</a>
            <i class="fa-solid fa-chevron-right text-xs mx-2"></i>
            <span class="text-zinc-500 font-medium">Details</span>
        </nav>
    </div>
    <a href="<?= base_url('owner/food-orders') ?>"
       class="inline-flex items-center gap-2 bg-card hover:bg-card border border-zinc-700 text-zinc-500 font-medium px-4 py-2 rounded-lg transition-colors">
        <i class="fa-solid fa-arrow-left"></i> Back to Orders
    </a>
</div>
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Left Column: Items & Details -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Ordered Items -->
        <div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-xl overflow-hidden">
            <div class="px-6 py-4 border-b border-zinc-800">
                <h2 class="font-semibold text-white">Ordered Items</h2>
            </div>
            <div class="divide-y divide-zinc-800">
                <?php foreach($items as $item): ?>
                <div class="p-6 flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <?php if ($item->item_image): ?>
                            <img src="<?= base_url('uploads/food_items/' . $item->item_image) ?>" class="w-16 h-16 rounded object-cover border border-zinc-700">
                        <?php else: ?>
                            <div class="w-16 h-16 rounded bg-card flex items-center justify-center text-zinc-600">
                                <i class="fa-solid fa-burger text-xl"></i>
                            </div>
                        <?php endif; ?>
                        <div>
                            <div class="font-medium text-white text-lg"><?= esc($item->item_name) ?></div>
                            <div class="text-sm text-zinc-600 mt-1">Rp <?= number_format($item->price, 0, ',', '.') ?> &times; <?= $item->quantity ?></div>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="text-lg font-bold text-white">Rp <?= number_format($item->subtotal, 0, ',', '.') ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="px-6 py-4 bg-card/50 border-t border-zinc-800 flex justify-between items-center">
                <span class="text-zinc-600 font-medium">Total Amount</span>
                <span class="text-2xl font-bold text-white">Rp <?= number_format($order->total_amount, 0, ',', '.') ?></span>
            </div>
        </div>

        <div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-xl overflow-hidden mt-6">
            <div class="px-6 py-4 border-b border-zinc-800">
                <h2 class="font-semibold text-white">Delivery Information</h2>
            </div>
            <div class="p-6 space-y-4 text-sm">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-card flex items-center justify-center text-zinc-600">
                        <i class="fa-solid fa-truck-fast"></i>
                    </div>
                    <div>
                        <div class="text-zinc-600 text-xs">Pickup Method</div>
                        <div class="text-white font-medium capitalize"><?= str_replace('_', ' ', esc($order->pickup_method)) ?></div>
                    </div>
                </div>
                <?php if ($order->pickup_method === 'deliver_to_seat'): ?>
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-card flex items-center justify-center text-zinc-600">
                        <i class="fa-solid fa-couch"></i>
                    </div>
                    <div>
                        <div class="text-zinc-600 text-xs">Studio & Seat</div>
                        <div class="text-white font-medium">Studio ID: <?= esc($order->studio_id) ?> | Seat: <?= esc($order->seat_number) ?></div>
                    </div>
                </div>
                <?php endif; ?>
                <?php if ($order->special_request): ?>
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-card flex items-center justify-center text-zinc-600">
                        <i class="fa-solid fa-bell-concierge"></i>
                    </div>
                    <div>
                        <div class="text-zinc-600 text-xs">Special Request</div>
                        <div class="text-white font-medium"><?= esc($order->special_request) ?></div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <?php if($order->notes): ?>
        <!-- Order Notes -->
        <div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-xl p-6">
            <h3 class="font-semibold text-white mb-2 flex items-center gap-2">
                <i class="fa-regular fa-note-sticky text-zinc-600"></i> Customer Notes
            </h3>
            <p class="text-zinc-500 text-sm bg-card/50 p-4 rounded-lg border border-zinc-800">
                <?= nl2br(esc($order->notes)) ?>
            </p>
        </div>
        <?php endif; ?>
    </div>

    <!-- Right Column: Info & Status Update -->
    <div class="space-y-6">
        <!-- Update Status -->
        <div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-xl p-6">
            <h2 class="font-semibold text-white mb-4">Update Order Status</h2>
            <form action="<?= base_url('owner/food-orders/update-status/'.$order->id) ?>" method="POST" class="space-y-4">
                <?= csrf_field() ?>
                <select name="status" class="w-full px-4 py-3 bg-card border border-zinc-700 text-white rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary transition-colors">
                    <?php 
                    $statuses = ['pending', 'confirmed', 'preparing', 'ready', 'completed', 'cancelled'];
                    foreach($statuses as $st): ?>
                        <option value="<?= $st ?>" <?= $order->status === $st ? 'selected' : '' ?>><?= ucfirst(str_replace('_', ' ', $st)) ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="w-full inline-flex justify-center items-center gap-2 bg-primary hover:bg-red-700 text-white font-medium px-6 py-3 rounded-lg shadow shadow-primary/30 transition-all">
                    <i class="fa-solid fa-rotate"></i> Update Status
                </button>
            </form>
        </div>

        <!-- Customer Details -->
        <div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-xl p-6">
            <h2 class="font-semibold text-white mb-4">Customer Details</h2>
            <div class="space-y-3 text-sm">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-card flex items-center justify-center text-zinc-600">
                        <i class="fa-solid fa-user"></i>
                    </div>
                    <div>
                        <div class="text-zinc-600 text-xs">Name</div>
                        <div class="text-white font-medium"><?= esc($order->name) ?></div>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-card flex items-center justify-center text-zinc-600">
                        <i class="fa-solid fa-envelope"></i>
                    </div>
                    <div>
                        <div class="text-zinc-600 text-xs">Email</div>
                        <div class="text-white font-medium"><?= esc($order->email) ?></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment Info -->
        <div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-xl p-6">
            <h2 class="font-semibold text-white mb-4">Payment Information</h2>
            <div class="space-y-4 text-sm">
                <div class="flex justify-between pb-3 border-b border-zinc-800">
                    <span class="text-zinc-600">Status</span>
                    <?php if ($order->payment_status === 'paid'): ?>
                        <span class="text-green-400 font-medium"><i class="fa-solid fa-check-circle mr-1"></i> Paid</span>
                    <?php elseif ($order->payment_status === 'failed' || $order->payment_status === 'expired'): ?>
                        <span class="text-red-400 font-medium"><i class="fa-solid fa-times-circle mr-1"></i> <?= ucfirst($order->payment_status) ?></span>
                    <?php else: ?>
                        <span class="text-yellow-500 font-medium"><i class="fa-solid fa-clock mr-1"></i> Pending</span>
                    <?php endif; ?>
                </div>
                <div class="flex justify-between pb-3 border-b border-zinc-800">
                    <span class="text-zinc-600">Type</span>
                    <span class="text-white"><?= esc($order->payment_type) ?: '-' ?></span>
                </div>
                <div class="flex flex-col gap-1">
                    <span class="text-zinc-600">Transaction ID (Midtrans)</span>
                    <span class="text-white text-xs font-mono break-all"><?= esc($order->midtrans_transaction_id) ?: '-' ?></span>
                </div>
            </div>
                    <div class="flex justify-between pb-3 border-b border-zinc-800">
                    <span class="text-zinc-600">Total Amount</span>
                    <span class="text-white">Rp <?= number_format($order->total_amount, 0, ',', '.') ?></span>
                </div>
                <div class="flex justify-between pb-3 border-b border-zinc-800">
                    <span class="text-zinc-600">Delivery Fee</span>
                    <span class="text-white">Rp <?= number_format($order->delivery_fee, 0, ',', '.') ?></span>
                </div>
                <div class="flex justify-between pb-3 border-b border-zinc-800">
                    <span class="text-zinc-600">Order Time</span>
                    <span class="text-white"><?= date('d M Y, H:i:s', strtotime($order->created_at)) ?></span>
                </div>
                <div class="flex justify-between pb-3 border-b border-zinc-800">
                    <span class="text-zinc-600">Payment Time</span>
                    <span class="text-white"><?= $order->updated_at && $order->payment_status === 'paid' ? date('d M Y, H:i:s', strtotime($order->updated_at)) : '-' ?></span>
                </div>
            </div>
        </div>

        <!-- Mock Scanner -->
        <?php if ($order->pickup_method === 'pickup_counter'): ?>
        <div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-xl p-6 border-dashed border-primary">
            <h2 class="font-semibold text-white mb-2 flex items-center gap-2">
                <i class="fa-solid fa-qrcode text-primary"></i> Scan QR Code
            </h2>
            <p class="text-xs text-zinc-600 mb-4">Simulate scanner input to validate token.</p>
            <form action="<?= base_url('owner/food-orders/validate-qr') ?>" method="POST" class="space-y-4">
                <?= csrf_field() ?>
                <input type="text" name="qr_token" placeholder="Paste scanned token here" class="w-full px-4 py-3 bg-card border border-zinc-700 text-white rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary transition-colors text-xs font-mono" required>
                <button type="submit" class="w-full inline-flex justify-center items-center gap-2 bg-card hover:bg-card text-white font-medium px-6 py-3 rounded-lg border border-zinc-700 transition-all">
                    Validate Token
                </button>
            </form>
        </div>
        <?php endif; ?>
    </div>
    </div>
</div>

<?= $this->endSection() ?>
