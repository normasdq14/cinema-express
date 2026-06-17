<?= $this->extend('layouts/customer') ?>
<?= $this->section('content') ?>

<div class="max-w-3xl mx-auto px-4 py-12 text-center">
    
    <div class="w-20 h-20 bg-green-500/20 text-green-500 rounded-full flex items-center justify-center text-4xl mx-auto mb-6">
        <i class="fa-solid fa-check"></i>
    </div>
    
    <h1 class="text-3xl font-bold text-white mb-2">Booking Created Successfully!</h1>
    <p class="text-zinc-400 mb-8">Booking Code: <span class="text-white font-mono font-bold bg-zinc-800 px-2 py-1 rounded"><?= esc($booking->booking_code) ?></span></p>

    <div class="bg-card border border-zinc-800 rounded-2xl p-8 max-w-xl mx-auto mb-8 shadow-xl relative overflow-hidden">
        <!-- Ticket cut effect -->
        <div class="absolute top-1/2 -left-4 w-8 h-8 bg-[#0a0a0a] rounded-full transform -translate-y-1/2"></div>
        <div class="absolute top-1/2 -right-4 w-8 h-8 bg-[#0a0a0a] rounded-full transform -translate-y-1/2"></div>
        
        <h2 class="text-xl font-bold text-white mb-6 border-b border-zinc-800 pb-4 border-dashed">Payment Details</h2>
        
        <div class="space-y-4 text-left">
            <div class="flex justify-between">
                <span class="text-zinc-400">Status</span>
                <span class="text-yellow-400 font-bold uppercase tracking-wider text-sm bg-yellow-400/10 px-3 py-1 rounded-full"><?= esc($booking->status) ?></span>
            </div>
            <div class="flex justify-between">
                <span class="text-zinc-400">Total Tickets</span>
                <span class="text-white font-medium"><?= $booking->total_tickets ?></span>
            </div>
            <div class="flex justify-between">
                <span class="text-zinc-400">Total Price</span>
                <span class="text-white font-medium">Rp <?= number_format($booking->total_price, 0, ',', '.') ?></span>
            </div>
            <?php if($booking->discount_amount > 0): ?>
            <div class="flex justify-between text-green-400">
                <span>Discount</span>
                <span>- Rp <?= number_format($booking->discount_amount, 0, ',', '.') ?></span>
            </div>
            <?php endif; ?>
            <div class="flex justify-between border-t border-zinc-800 border-dashed pt-4 mt-4">
                <span class="text-white font-bold">Total Payment</span>
                <span class="text-primary font-bold text-xl">Rp <?= number_format($booking->final_amount, 0, ',', '.') ?></span>
            </div>
        </div>
    </div>

    <div class="flex flex-col sm:flex-row justify-center gap-4">
        <!-- Midtrans integration placeholder -->
        <button class="bg-primary hover:bg-red-700 text-white font-bold py-3 px-8 rounded-xl shadow-[0_5px_15px_rgba(229,9,20,0.3)] transition-all">
            <i class="fa-solid fa-credit-card mr-2"></i> Pay Now (Midtrans)
        </button>
        <a href="<?= base_url('customer/history') ?>" class="bg-zinc-800 hover:bg-zinc-700 border border-zinc-700 text-white font-medium py-3 px-8 rounded-xl transition-all">
            View My Tickets
        </a>
    </div>
    
    <p class="text-sm text-zinc-500 mt-8"><i class="fa-solid fa-circle-info mr-1"></i> Please complete your payment within 15 minutes to secure your seats.</p>
</div>

<?= $this->endSection() ?>
