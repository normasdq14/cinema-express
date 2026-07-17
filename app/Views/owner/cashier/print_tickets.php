<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?? 'Print Tickets' ?></title>
    <style>
        /* Thermal Printer Styles (typically 58mm or 80mm width) */
        @page { margin: 0; }
        body {
            font-family: 'Courier New', Courier, monospace;
            width: 80mm; /* 80mm POS Thermal width */
            margin: 0 auto;
            padding: 0;
            color: #000;
            background: #fff;
            font-size: 14px;
            line-height: 1.3;
        }
        
        .ticket {
            padding: 20px 10px;
            page-break-after: always; /* Force printer to cut / start new page for each ticket */
        }
        
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-left { text-align: left; }
        .font-bold { font-weight: bold; }
        .text-lg { font-size: 18px; }
        .text-xl { font-size: 22px; }
        .mb-1 { margin-bottom: 5px; }
        .mb-2 { margin-bottom: 15px; }
        .mt-2 { margin-top: 15px; }
        
        .divider {
            border-top: 2px dashed #000;
            margin: 15px 0;
        }
        
        .flex { display: flex; }
        .justify-between { justify-content: space-between; }
        
        table { width: 100%; border-collapse: collapse; }
        td { vertical-align: top; padding: 3px 0; }
        
        .qr-code { width: 140px; height: 140px; margin: 0 auto; display: block; }

        .seat-badge {
            font-size: 24px;
            font-weight: bold;
            border: 2px solid #000;
            padding: 5px 15px;
            display: inline-block;
            margin: 10px 0;
        }

        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    
    <div class="no-print" style="margin: 20px; text-align: center;">
        <button onclick="window.print()" style="padding: 10px 20px; font-size: 16px; cursor: pointer;">Print Now</button>
        <button onclick="window.location.href='<?= base_url('owner/cashier/receipt/' . $booking->receipt_number) ?>'" style="padding: 10px 20px; font-size: 16px; cursor: pointer;">Back to Receipt</button>
    </div>

    <?php foreach ($bookingSeats as $index => $seat): ?>
    <div class="ticket">
        <div class="text-center mb-2">
            <div class="font-bold text-xl mb-1">CINEMA EXPRESS</div>
            <div>ADMIT ONE</div>
        </div>
        
        <div class="divider"></div>
        
        <div class="text-center font-bold text-xl mb-2">
            <?= esc($booking->movie_title) ?>
        </div>
        
        <div class="text-center mb-2">
            <div class="font-bold text-lg"><?= esc($booking->cinema_name) ?></div>
            <div>Studio: <?= esc($booking->studio_name) ?></div>
        </div>

        <div class="flex justify-between mb-1 font-bold">
            <div>Date</div>
            <div>Time</div>
        </div>
        <div class="flex justify-between mb-2">
            <div><?= date('d M Y', strtotime($booking->show_date)) ?></div>
            <div><?= date('H:i', strtotime($booking->start_time)) ?></div>
        </div>
        
        <div class="divider"></div>

        <div class="text-center">
            <div>SEAT</div>
            <div class="seat-badge"><?= esc($seat->seat_number) ?></div>
        </div>

        <div class="divider"></div>

        <div class="text-center mb-2">
            <div>Ticket <?= $index + 1 ?> of <?= count($bookingSeats) ?></div>
            <div style="font-size: 10px; margin-top: 5px;">Booking: <?= esc($booking->booking_code) ?></div>
        </div>
        
        <div class="text-center mt-2">
            <img src="<?= $qrCode ?>" class="qr-code" alt="QR Code">
        </div>

        <div class="text-center mt-2 font-bold" style="font-size: 12px;">
            Please present this ticket<br>at the studio entrance.
        </div>
    </div>
    <?php endforeach; ?>

</body>
</html>
