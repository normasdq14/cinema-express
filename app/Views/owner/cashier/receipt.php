<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?? 'Receipt' ?></title>
    <style>
        /* Thermal Printer Styles (typically 58mm or 80mm width) */
        @page { margin: 0; }
        body {
            font-family: 'Courier New', Courier, monospace;
            width: 80mm; /* 80mm POS Thermal width */
            margin: 0 auto;
            padding: 10px;
            color: #000;
            background: #fff;
            font-size: 12px;
            line-height: 1.2;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-left { text-align: left; }
        .font-bold { font-weight: bold; }
        .text-lg { font-size: 16px; }
        .text-xl { font-size: 20px; }
        .mb-1 { margin-bottom: 5px; }
        .mb-2 { margin-bottom: 10px; }
        .mt-2 { margin-top: 10px; }
        .py-1 { padding: 5px 0; }
        .py-2 { padding: 10px 0; }
        
        .divider {
            border-top: 1px dashed #000;
            margin: 10px 0;
        }
        
        .flex { display: flex; }
        .justify-between { justify-content: space-between; }
        
        table { width: 100%; border-collapse: collapse; }
        td { vertical-align: top; padding: 2px 0; }
        
        .qr-code { width: 120px; height: 120px; margin: 0 auto; display: block; }

        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    
    <div class="no-print" style="margin-bottom: 20px; text-align: center;">
        <button onclick="window.print()" style="padding: 10px 20px; font-size: 16px; cursor: pointer;">Print Receipt</button>
        <?php if ($booking): ?>
            <button onclick="window.location.href='<?= base_url('owner/cashier/print-tickets/' . $booking->booking_code) ?>'" style="padding: 10px 20px; font-size: 16px; cursor: pointer;">Print Tickets</button>
        <?php endif; ?>
        <button onclick="window.location.href='<?= base_url('owner/cashier/pos') ?>'" style="padding: 10px 20px; font-size: 16px; cursor: pointer;">Back to POS</button>
    </div>

    <!-- Receipt Header -->
    <div class="text-center mb-2">
        <div class="font-bold text-xl mb-1">CINEMA EXPRESS</div>
        <div>Jl. Bioskop Raya No. 123</div>
        <div>Telp: (021) 1234567</div>
    </div>
    
    <div class="divider"></div>
    
    <div class="flex justify-between">
        <div>Receipt: <?= esc($receiptNumber) ?></div>
        <div><?= date('d/m/y H:i') ?></div>
    </div>
    <div class="flex justify-between mb-2">
        <div>Cashier: <?= esc(session()->get('userName')) ?></div>
        <div>POS-01</div>
    </div>

    <div class="divider"></div>

    <!-- Ticket Section -->
    <?php if ($booking): ?>
        <div class="font-bold text-center mb-1">=== MOVIE TICKET ===</div>
        <div class="mb-1 font-bold"><?= esc($booking->movie_title) ?></div>
        <div class="mb-2">
            <?= esc($booking->cinema_name) ?> - <?= esc($booking->studio_name) ?><br>
            Date: <?= date('d M Y', strtotime($booking->show_date)) ?><br>
            Time: <?= date('H:i', strtotime($booking->start_time)) ?>
        </div>
        
        <table>
            <tr>
                <td>Seats (<?= $booking->total_tickets ?>x)</td>
                <td class="text-right">
                    <?php 
                        $seatArr = array_map(function($s){ return $s->seat_number; }, $bookingSeats);
                        echo implode(', ', $seatArr);
                    ?>
                </td>
            </tr>
            <tr>
                <td>Ticket Price</td>
                <td class="text-right">Rp <?= number_format($booking->total_price, 0, ',', '.') ?></td>
            </tr>
            <?php if ($booking->discount_amount > 0): ?>
            <tr>
                <td>Discount</td>
                <td class="text-right">- Rp <?= number_format($booking->discount_amount, 0, ',', '.') ?></td>
            </tr>
            <?php endif; ?>
        </table>
        
        <div class="divider"></div>
    <?php endif; ?>

    <!-- Food & Beverage Section -->
    <?php if ($foodOrder): ?>
        <div class="font-bold text-center mb-1">=== FOOD & BEVERAGE ===</div>
        
        <table>
            <?php foreach ($foodItems as $item): ?>
            <tr>
                <td><?= $item->quantity ?>x <?= esc($item->name) ?></td>
                <td class="text-right">Rp <?= number_format($item->subtotal, 0, ',', '.') ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
        
        <div class="divider"></div>
    <?php endif; ?>

    <!-- Totals -->
    <?php 
        $grandTotal = 0;
        if ($booking) $grandTotal += $booking->final_amount;
        if ($foodOrder) $grandTotal += $foodOrder->total_amount;
    ?>
    <table>
        <tr class="font-bold text-lg">
            <td>GRAND TOTAL</td>
            <td class="text-right">Rp <?= number_format($grandTotal, 0, ',', '.') ?></td>
        </tr>
    </table>

    <div class="divider"></div>
    
    <div class="text-center mt-2 mb-2">
        <img src="<?= $qrCode ?>" class="qr-code" alt="QR Code">
        <div style="font-size: 10px; margin-top: 5px;">Scan for E-Ticket</div>
    </div>

    <div class="text-center mt-2 font-bold">
        THANK YOU FOR VISITING<br>
        CINEMA EXPRESS
    </div>
    
    <div class="divider"></div>
    <div style="font-size: 10px; text-align: center;">
        * Tickets sold are non-refundable *
    </div>

</body>
</html>
