<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Receipt - <?= $dto->receiptNumber ?></title>
    <style>
        body { font-family: monospace; width: 300px; margin: 0 auto; }
        .center { text-align: center; }
        .right { text-align: right; }
        .line { border-top: 1px dashed #000; margin: 10px 0; }
        table { width: 100%; border-collapse: collapse; }
        td, th { padding: 2px 0; font-size: 12px; }
        .title { font-size: 16px; font-weight: bold; }
    </style>
</head>
<body onload="window.print()">
    <div class="center">
        <div class="title">CINEMA EXPRESS</div>
        <div>Receipt: <?= $dto->receiptNumber ?></div>
        <div>Cashier: <?= $dto->cashierName ?></div>
        <div>Date: <?= $dto->date ?></div>
    </div>
    
    <div class="line"></div>
    
    <table>
        <?php foreach ($dto->items as $item): ?>
        <tr>
            <td colspan="3"><?= $item['name'] ?></td>
        </tr>
        <tr>
            <td><?= $item['qty'] ?>x</td>
            <td class="right">Rp <?= number_format($item['price'], 0, ',', '.') ?></td>
            <td class="right">Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
    
    <div class="line"></div>
    
    <table>
        <tr>
            <td>Subtotal</td>
            <td class="right">Rp <?= number_format($dto->subtotal, 0, ',', '.') ?></td>
        </tr>
        <tr>
            <td>Tax</td>
            <td class="right">Rp <?= number_format($dto->tax, 0, ',', '.') ?></td>
        </tr>
        <tr>
            <th>Grand Total</th>
            <th class="right">Rp <?= number_format($dto->grandTotal, 0, ',', '.') ?></th>
        </tr>
    </table>
    
    <div class="line"></div>
    
    <table>
        <tr>
            <td>Payment Method</td>
            <td class="right"><?= strtoupper($dto->paymentMethod) ?></td>
        </tr>
        <tr>
            <td>Amount Paid</td>
            <td class="right">Rp <?= number_format($dto->amountPaid, 0, ',', '.') ?></td>
        </tr>
        <tr>
            <td>Change</td>
            <td class="right">Rp <?= number_format($dto->changeAmount, 0, ',', '.') ?></td>
        </tr>
    </table>
    
    <div class="line"></div>
    <div class="center">
        <p>Thank you for your purchase!</p>
    </div>
</body>
</html>
