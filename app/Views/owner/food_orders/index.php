<?= $this->extend('layouts/owner') ?>
<?= $this->section('content') ?>

<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-white">Food Orders</h1>
        <nav class="text-sm text-zinc-600 mt-1">
            <i class="fa-solid fa-house mr-1"></i>
            <a href="<?= base_url('owner/dashboard') ?>" class="hover:text-white">Dashboard</a>
            <i class="fa-solid fa-chevron-right text-xs mx-2"></i>
            <span class="text-zinc-500 font-medium">Food Orders</span>
        </nav>
    </div>
</div>
<div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-card/50 border-b border-zinc-800 text-xs uppercase tracking-wider text-zinc-600">
                    <th class="p-4 font-medium">Order #</th>
                    <th class="p-4 font-medium">Customer</th>
                    <th class="p-4 font-medium">Total Amount</th>
                    <th class="p-4 font-medium">Order Status</th>
                    <th class="p-4 font-medium">Payment</th>
                    <th class="p-4 font-medium">Date</th>
                    <th class="p-4 font-medium text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-800 text-sm text-zinc-500">
                <?php if (empty($orders)): ?>
                <tr>
                    <td colspan="7" class="p-8 text-center text-zinc-600">
                        <i class="fa-solid fa-receipt text-4xl mb-3 block opacity-20"></i>
                        No orders found.
                    </td>
                </tr>
                <?php else: ?>
                    <?php foreach ($orders as $order): ?>
                    <tr class="hover:bg-card/40 transition-colors group">
                        <td class="p-4 font-medium text-white">
                            <?= esc($order->order_number) ?>
                        </td>
                        <td class="p-4">
                            <div class="font-medium text-white"><?= esc($order->name) ?></div>
                            <div class="text-xs text-zinc-600"><?= esc($order->email) ?></div>
                        </td>
                        <td class="p-4 font-medium text-white">
                            Rp <?= number_format($order->total_amount, 0, ',', '.') ?>
                        </td>
                        <td class="p-4">
                            <?php 
                                $statusColors = [
                                    'pending' => 'bg-yellow-500/10 text-yellow-500 border-yellow-500/20',
                                    'confirmed' => 'bg-blue-500/10 text-blue-400 border-blue-500/20',
                                    'preparing' => 'bg-purple-500/10 text-purple-400 border-purple-500/20',
                                    'ready' => 'bg-indigo-500/10 text-indigo-400 border-indigo-500/20',
                                    'completed' => 'bg-green-500/10 text-green-400 border-green-500/20',
                                    'cancelled' => 'bg-red-500/10 text-red-400 border-red-500/20',
                                ];
                                $color = $statusColors[$order->status] ?? 'bg-card text-zinc-600 border-zinc-700';
                            ?>
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium border <?= $color ?>">
                                <?= ucfirst(esc($order->status)) ?>
                            </span>
                        </td>
                        <td class="p-4">
                            <?php if ($order->payment_status === 'paid'): ?>
                                <span class="inline-flex items-center gap-1.5 text-green-400 text-xs font-medium">
                                    <i class="fa-solid fa-check-circle"></i> Paid
                                </span>
                            <?php elseif ($order->payment_status === 'failed' || $order->payment_status === 'expired'): ?>
                                <span class="inline-flex items-center gap-1.5 text-red-400 text-xs font-medium">
                                    <i class="fa-solid fa-times-circle"></i> <?= ucfirst($order->payment_status) ?>
                                </span>
                            <?php else: ?>
                                <span class="inline-flex items-center gap-1.5 text-yellow-500 text-xs font-medium">
                                    <i class="fa-solid fa-clock"></i> Pending
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="p-4 text-xs text-zinc-600">
                            <?= date('d M Y, H:i', strtotime($order->created_at)) ?>
                        </td>
                        <td class="p-4 text-right">
                            <a href="<?= base_url('owner/food-orders/show/'.$order->id) ?>" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-card hover:bg-blue-500/10 text-zinc-600 hover:text-blue-400 transition-colors tooltip" data-tip="View Details">
                                <i class="fa-solid fa-eye text-xs"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
