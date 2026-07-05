<?php

namespace App\Events;

class FoodOrderCreatedEvent
{
    public int $orderId;
    public string $orderNumber;
    public ?string $transactionUuid;
    public ?int $customerId;
    public float $totalAmount;
    public string $paymentMethod;
    public int $cinemaId;
    
    public function __construct(
        int $orderId, 
        string $orderNumber, 
        ?string $transactionUuid, 
        ?int $customerId,
        float $totalAmount,
        string $paymentMethod,
        int $cinemaId
    ) {
        $this->orderId = $orderId;
        $this->orderNumber = $orderNumber;
        $this->transactionUuid = $transactionUuid;
        $this->customerId = $customerId;
        $this->totalAmount = $totalAmount;
        $this->paymentMethod = $paymentMethod;
        $this->cinemaId = $cinemaId;
    }
}
