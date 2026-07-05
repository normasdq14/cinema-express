<?php

namespace App\Print\Renderer;

use App\Print\DTO\PrintDTO;
use App\Print\DTO\TicketPrintDTO;

class HtmlTicketRenderer implements PrintRendererInterface
{
    public function render(PrintDTO $dto): string
    {
        if (!$dto instanceof TicketPrintDTO) {
            throw new \InvalidArgumentException("Expected TicketPrintDTO");
        }

        $seats       = $dto->seats;
        $bookingCode = htmlspecialchars($dto->bookingCode);
        $movieTitle  = htmlspecialchars($dto->movieTitle);
        $cinemaName  = htmlspecialchars($dto->cinemaName);
        $studioName  = htmlspecialchars($dto->studioName);
        $showDate    = htmlspecialchars($dto->showDate);
        $startTime   = htmlspecialchars(substr($dto->startTime, 0, 5));
        $qrCode      = $dto->qrCodeBase64; // already a base64 data URI

        $ticketsHtml = '';
        foreach ($seats as $seat) {
            $seatLabel = htmlspecialchars($seat);
            $ticketsHtml .= <<<HTML
            <div class="ticket">
                <div class="header">
                    CINEMA EXPRESS
                    <div>{$cinemaName}</div>
                </div>
                <div class="movie-title">{$movieTitle}</div>
                <div class="details">
                    <div class="row"><span>Date:</span><strong>{$showDate}</strong></div>
                    <div class="row"><span>Time:</span><strong>{$startTime}</strong></div>
                    <div class="row"><span>Studio:</span><strong>{$studioName}</strong></div>
                    <div class="row"><span>Booking Code:</span><strong>{$bookingCode}</strong></div>
                </div>
                <div class="seat">SEAT: {$seatLabel}</div>
                <div class="qr-code">
                    <img src="{$qrCode}" alt="QR Code" width="120">
                </div>
            </div>
HTML;
        }

        return <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Ticket - {$bookingCode}</title>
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
<body>
{$ticketsHtml}
</body>
</html>
HTML;
    }
}

