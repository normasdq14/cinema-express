<?= $this->extend('layouts/customer') ?>
<?= $this->section('content') ?>

<?php
    $qrService = new \App\Services\QrcodeService();
    $qrCodeUri = $qrService->generateBase64QrCode($booking->booking_code);
?>

<div class="max-w-4xl mx-auto px-4 py-12">
    
    <div class="flex items-center gap-3 mb-8">
        <a href="<?= base_url('customer/history') ?>" class="w-10 h-10 rounded-full bg-card flex items-center justify-center text-white hover:bg-zinc-700 transition-colors">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <h1 class="text-2xl font-bold text-white">E-Tiket</h1>
    </div>

    <!-- Ticket Container -->
    <div class="bg-card rounded-2xl overflow-hidden flex flex-col md:flex-row shadow-2xl relative">
        
        <!-- Cutout effect -->
        <div class="hidden md:block absolute top-0 bottom-0 left-2/3 border-l-2 border-dashed border-zinc-300 w-0 z-10"></div>
        <div class="hidden md:block absolute -top-4 left-2/3 w-8 h-8 bg-[#0a0a0a] rounded-full transform -translate-x-1/2 z-20"></div>
        <div class="hidden md:block absolute -bottom-4 left-2/3 w-8 h-8 bg-[#0a0a0a] rounded-full transform -translate-x-1/2 z-20"></div>

        <!-- Left Side: Movie Details -->
        <div class="w-full md:w-2/3 p-8 flex flex-col justify-between relative bg-card">
            
            <div class="flex gap-6 mb-8">
                <?php 
                    $pUrl = $booking->poster;
                ?>
                <?php if(!empty($pUrl)): ?>
                    <?php $posterSrc = filter_var($pUrl, FILTER_VALIDATE_URL) ? $pUrl : base_url('uploads/posters/' . $pUrl); ?>
                    <img src="<?= $posterSrc ?>" alt="<?= esc($booking->movie_title) ?>" class="w-32 h-48 object-cover rounded-xl shadow-md">
                <?php else: ?>
                    <div class="w-32 h-48 bg-zinc-900 border border-zinc-800 rounded-xl flex items-center justify-center shadow-md">
                        <i class="fa-solid fa-film text-4xl text-zinc-700"></i>
                    </div>
                <?php endif; ?>
                <div class="flex-1">
                    <h2 class="text-3xl font-black text-white mb-1 uppercase tracking-tight"><?= esc($booking->movie_title) ?></h2>
                    <p class="text-zinc-600 font-medium mb-4"><?= esc($booking->cinema_name) ?></p>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-xs text-zinc-600 uppercase tracking-wider font-bold mb-1">Tanggal</p>
                            <p class="text-white font-bold"><?= date('D, d M Y', strtotime($booking->show_date)) ?></p>
                        </div>
                        <div>
                            <p class="text-xs text-zinc-600 uppercase tracking-wider font-bold mb-1">Waktu</p>
                            <p class="text-white font-bold"><?= date('H:i', strtotime($booking->start_time)) ?> WIB</p>
                        </div>
                        <div>
                            <p class="text-xs text-zinc-600 uppercase tracking-wider font-bold mb-1">Studio</p>
                            <p class="text-white font-bold"><?= esc($booking->studio_name) ?></p>
                        </div>
                        <div>
                            <p class="text-xs text-zinc-600 uppercase tracking-wider font-bold mb-1">Kursi (<?= $booking->total_tickets ?>)</p>
                            <div class="flex flex-wrap gap-1">
                                <?php foreach($booking->seats as $seat): ?>
                                    <span class="inline-block bg-primary text-white text-xs font-bold px-1.5 py-0.5 rounded"><?= esc($seat->seat_row . $seat->seat_number) ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="border-t border-zinc-200 pt-6">
                <div class="flex justify-between items-end">
                    <div>
                        <p class="text-xs text-zinc-600 uppercase tracking-wider font-bold mb-1">Pelanggan</p>
                        <p class="text-white font-bold"><?= esc($booking->user_name) ?></p>
                    </div>
                    <div class="text-right">
                        <p class="text-xs text-zinc-600 uppercase tracking-wider font-bold mb-1">Total Bayar</p>
                        <p class="text-2xl font-black text-primary">Rp <?= number_format($booking->final_amount, 0, ',', '.') ?></p>
                    </div>
                </div>
            </div>
            
            <!-- CINEMA EXPRESS WATERMARK -->
            <div class="absolute bottom-4 left-8 opacity-5">
                <h1 class="text-5xl font-black tracking-tighter">CINEMA<span class="text-primary">EXPRESS</span></h1>
            </div>
        </div>

        <!-- Right Side: QR Code -->
        <div class="w-full md:w-1/3 bg-zinc-50 p-8 flex flex-col items-center justify-center border-t-2 border-dashed border-zinc-300 md:border-t-0 md:border-l-0">
            
            <p class="text-xs font-bold text-zinc-600 uppercase tracking-widest mb-4 text-center">Pindai di gerbang</p>
            
            <div class="bg-card p-3 rounded-2xl shadow-sm border border-zinc-200 mb-6 w-48 h-48 flex items-center justify-center">
                <img src="<?= $qrCodeUri ?>" alt="QR Code" class="w-full h-full object-contain">
            </div>

            <p class="text-xs text-zinc-600 uppercase tracking-wider font-bold mb-1">Kode Booking</p>
            <p class="text-xl font-mono font-black text-zinc-900 tracking-widest"><?= esc($booking->booking_code) ?></p>
            
        </div>
        
    </div>
    
    <div class="text-center mt-8">
        <button onclick="window.print()" class="bg-card hover:bg-zinc-700 text-white font-bold py-3 px-8 rounded-xl transition-all shadow-lg mr-4">
            <i class="fa-solid fa-print mr-2"></i> Cetak Tiket
        </button>
        <a href="<?= base_url('customer/booking/print-tickets/' . $booking->booking_code . '?format=pdf') ?>" class="inline-block bg-primary hover:bg-red-700 text-white font-bold py-3 px-8 rounded-xl transition-all shadow-lg">
            <i class="fa-solid fa-download mr-2"></i> Unduh PDF
        </a>
    </div>

</div>

<!-- Print Styles -->
<style>
@media print {
    body * {
        visibility: hidden;
    }
    .bg-card, .bg-card, .bg-[#0a0a0a] {
        background-color: transparent !important;
    }
    h1, h2, h3, p, span {
        color: #000 !important;
    }
    .text-primary {
        color: #e50914 !important;
    }
    .max-w-4xl > div:nth-child(2) {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        visibility: visible;
        box-shadow: none !important;
        border: 2px solid #ccc;
    }
    .max-w-4xl > div:nth-child(2) * {
        visibility: visible;
    }
}
</style>

<?= $this->endSection() ?>
