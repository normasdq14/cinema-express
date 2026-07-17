<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt - <?= esc($booking->booking_code) ?></title>
    <style>
        @page { size: 80mm auto; margin: 0; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { 
            font-family: 'Courier New', monospace; 
            width: 80mm; 
            margin: 0 auto; 
            padding: 4mm; 
            background: #fff;
            color: #000;
            font-size: 12px;
        }
        .center { text-align: center; }
        .bold { font-weight: bold; }
        .line { border-top: 1px dashed #000; margin: 6px 0; }
        .flex-row { display: flex; justify-content: space-between; align-items: center; }
        .mb { margin-bottom: 4px; }
        h1 { font-size: 18px; letter-spacing: 2px; margin-bottom: 2px; }
        .small { font-size: 10px; color: #555; }
        .qr { margin: 10px auto; width: 120px; height: 120px; }
        .qr img { width: 100%; height: 100%; }
        .seat-badge { display: inline-block; border: 1px solid #000; padding: 1px 6px; margin: 1px; font-weight: bold; font-size: 11px; }
    </style>
</head>
<body onload="window.print()">
    <div class="center mb">
        <h1 class="bold">CINEMA EXPRESS</h1>
        <p class="small">Movie Ticketing System</p>
    </div>
    
    <div class="line"></div>
    
    <div class="center mb">
        <p class="bold" style="font-size:14px;"><?= esc($booking->movie_title) ?></p>
    </div>
    
    <div class="line"></div>

    <div class="mb">
        <div class="flex-row mb">
            <span>Cinema</span>
            <span class="bold"><?= esc($booking->cinema_name) ?></span>
        </div>
        <div class="flex-row mb">
            <span>Studio</span>
            <span class="bold"><?= esc($booking->studio_name) ?></span>
        </div>
        <div class="flex-row mb">
            <span>Date</span>
            <span class="bold"><?= date('d/m/Y', strtotime($booking->show_date)) ?></span>
        </div>
        <div class="flex-row mb">
            <span>Time</span>
            <span class="bold"><?= date('H:i', strtotime($booking->start_time)) ?> WIB</span>
        </div>
    </div>

    <div class="line"></div>

    <div class="mb">
        <p class="mb">Seats:</p>
        <div>
            <?php foreach ($booking->seats as $seat): ?>
                <span class="seat-badge"><?= esc($seat->seat_row . $seat->seat_number) ?></span>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="line"></div>
    
    <div class="mb">
        <div class="flex-row mb">
            <span><?= $booking->total_tickets ?> Ticket(s)</span>
            <span>Rp <?= number_format($booking->total_price, 0, ',', '.') ?></span>
        </div>
        <?php if ($booking->discount_amount > 0): ?>
        <div class="flex-row mb">
            <span>Discount</span>
            <span>- Rp <?= number_format($booking->discount_amount, 0, ',', '.') ?></span>
        </div>
        <?php endif; ?>
        <div class="line"></div>
        <div class="flex-row bold" style="font-size: 14px;">
            <span>TOTAL</span>
            <span>Rp <?= number_format($booking->final_amount, 0, ',', '.') ?></span>
        </div>
    </div>

    <div class="line"></div>
    
    <div class="center">
        <div class="qr">
            <img src="<?= $qrCode ?>" alt="QR">
        </div>
        <p class="bold" style="letter-spacing:2px; font-size: 13px;"><?= esc($booking->booking_code) ?></p>
        <p class="small" style="margin-top:4px;">Scan at the entrance gate</p>
    </div>

    <div class="line"></div>
    
    <div class="center small" style="margin-top:8px;">
        <p>Thank you for your purchase!</p>
        <p><?= date('d/m/Y H:i:s') ?></p>
    </div>
</body>
</html>
