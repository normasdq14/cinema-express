<?= $this->extend('layouts/admin') ?>

<?= $this->section('title') ?>
Cashier Dashboard
<?= $this->endSection() ?>

<?= $this->section('header_actions') ?>
<a href="<?= base_url('admin/cashier/pos') ?>" class="bg-primary hover:bg-red-700 text-black font-semibold px-6 py-2.5 rounded-xl transition-all flex items-center gap-2 shadow-lg shadow-primary/20">
    <i class="fa-solid fa-cash-register"></i>
    Open POS Register
</a>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="flex flex-col gap-6">
    <div class="-mt-2 mb-2">
        <p class="text-zinc-600 text-sm">Welcome back, <?= esc(session()->get('userName')) ?>!</p>
    </div>

    <!-- Quick Stats -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-card/50 border border-zinc-800/50 p-5 rounded-2xl">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-green-500/10 text-green-500 rounded-xl flex items-center justify-center text-xl">
                    <i class="fa-solid fa-money-bill-wave"></i>
                </div>
                <div>
                    <p class="text-zinc-600 text-sm font-medium">Today's Revenue</p>
                    <h3 class="text-2xl font-bold text-white mt-1">Rp <?= number_format($todayRevenue ?? 0, 0, ',', '.') ?></h3>
                </div>
            </div>
        </div>

        <div class="bg-card/50 border border-zinc-800/50 p-5 rounded-2xl">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-blue-500/10 text-blue-500 rounded-xl flex items-center justify-center text-xl">
                    <i class="fa-solid fa-ticket"></i>
                </div>
                <div>
                    <p class="text-zinc-600 text-sm font-medium">Tickets Sold</p>
                    <h3 class="text-2xl font-bold text-white mt-1"><?= $todayTickets ?? 0 ?></h3>
                </div>
            </div>
        </div>

        <div class="bg-card/50 border border-zinc-800/50 p-5 rounded-2xl">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-orange-500/10 text-orange-500 rounded-xl flex items-center justify-center text-xl">
                    <i class="fa-solid fa-burger"></i>
                </div>
                <div>
                    <p class="text-zinc-600 text-sm font-medium">F&B Orders</p>
                    <h3 class="text-2xl font-bold text-white mt-1"><?= $todayFood ?? 0 ?></h3>
                </div>
            </div>
        </div>

        <div class="bg-card/50 border border-zinc-800/50 p-5 rounded-2xl">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-purple-500/10 text-purple-500 rounded-xl flex items-center justify-center text-xl">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </div>
                <div>
                    <p class="text-zinc-600 text-sm font-medium">Pending Orders</p>
                    <h3 class="text-2xl font-bold text-white mt-1"><?= $pendingOrders ?? 0 ?></h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Transactions -->
    <div class="bg-card/50 border border-zinc-800/50 rounded-2xl p-6">
        <h2 class="text-lg font-bold text-white mb-4">Recent Transactions</h2>
        <div class="flex flex-col items-center justify-center py-12 text-center">
            <div class="w-16 h-16 bg-card/50 text-zinc-600 rounded-full flex items-center justify-center text-2xl mb-4">
                <i class="fa-solid fa-receipt"></i>
            </div>
            <h3 class="text-white font-medium mb-1">No transactions yet</h3>
            <p class="text-zinc-600 text-sm">Transactions processed today will appear here.</p>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
