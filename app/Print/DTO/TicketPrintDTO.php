<?php

namespace App\Print\DTO;

class TicketPrintDTO extends PrintDTO
{
    public string $bookingCode;
    public string $movieTitle;
    public string $cinemaName;
    public string $studioName;
    public string $showDate;
    public string $startTime;
    public array $seats = []; 
    public string $qrCodeBase64;
    
    public function __construct(
        string $bookingCode,
        string $movieTitle,
        string $cinemaName,
        string $studioName,
        string $showDate,
        string $startTime,
        array $seats,
        string $qrCodeBase64
    ) {
        parent::__construct('ticket');
        $this->bookingCode = $bookingCode;
        $this->movieTitle = $movieTitle;
        $this->cinemaName = $cinemaName;
        $this->studioName = $studioName;
        $this->showDate = $showDate;
        $this->startTime = $startTime;
        $this->seats = $seats;
        $this->qrCodeBase64 = $qrCodeBase64;
    }
}
