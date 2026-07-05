<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Ticket - <?= $dto->bookingCode ?></title>
    <style>
        body { font-family: sans-serif; }
        .ticket { border: 1px solid #000; padding: 20px; width: 400px; margin-bottom: 20px; }
        .header { text-align: center; font-weight: bold; font-size: 18px; border-bottom: 1px dashed #000; padding-bottom: 10px; margin-bottom: 10px; }
        .movie-title { font-size: 22px; font-weight: bold; text-align: center; }
        .details { margin: 15px 0; }
        .row { display: flex; justify-content: space-between; margin-bottom: 5px; }
        .qr-code { text-align: center; margin-top: 15px; }
        .seat { font-size: 24px; font-weight: bold; text-align: center; border: 2px solid #000; padding: 10px; margin: 10px 0; }
    </style>
</head>
<body onload="window.print()">
    <?php foreach ($dto->seats as $seat): ?>
    <div class="ticket">
        <div class="header">
            CINEMA EXPRESS
            <div><?= $dto->cinemaName ?></div>
        </div>
        <div class="movie-title"><?= $dto->movieTitle ?></div>
        
        <div class="details">
            <div class="row">
                <span>Date:</span>
                <strong><?= $dto->showDate ?></strong>
            </div>
            <div class="row">
                <span>Time:</span>
                <strong><?= substr($dto->startTime, 0, 5) ?></strong>
            </div>
            <div class="row">
                <span>Studio:</span>
                <strong><?= $dto->studioName ?></strong>
            </div>
            <div class="row">
                <span>Booking Code:</span>
                <strong><?= $dto->bookingCode ?></strong>
            </div>
        </div>
        
        <div class="seat">
            SEAT: <?= $seat ?>
        </div>
        
        <div class="qr-code">
            <img src="<?= $dto->qrCodeBase64 ?>" alt="QR Code" width="120">
        </div>
    </div>
    <?php endforeach; ?>
</body>
</html>
