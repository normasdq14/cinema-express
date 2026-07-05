<?php

namespace App\Events;

class BookingPaidEvent
{
    public int $bookingId;
    public string $bookingCode;
    public ?string $transactionUuid;
    public ?int $customerId;
    public float $totalAmount;
    public string $paymentMethod;
    
    public function __construct(
        int $bookingId, 
        string $bookingCode, 
        ?string $transactionUuid, 
        ?int $customerId,
        float $totalAmount,
        string $paymentMethod = 'midtrans'
    ) {
        $this->bookingId = $bookingId;
        $this->bookingCode = $bookingCode;
        $this->transactionUuid = $transactionUuid;
        $this->customerId = $customerId;
        $this->totalAmount = $totalAmount;
        $this->paymentMethod = $paymentMethod;
    }
}
