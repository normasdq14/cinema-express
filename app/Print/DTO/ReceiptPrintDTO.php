<?php

namespace App\Print\DTO;

class ReceiptPrintDTO extends PrintDTO
{
    public string $receiptNumber;
    public string $cashierName;
    public string $date;
    public array $items = []; // ['name' => string, 'qty' => int, 'price' => float, 'subtotal' => float]
    public float $subtotal;
    public float $tax;
    public float $grandTotal;
    public string $paymentMethod;
    public float $amountPaid;
    public float $changeAmount;
    
    public function __construct(
        string $receiptNumber,
        string $cashierName,
        string $date,
        array $items,
        float $subtotal,
        float $tax,
        float $grandTotal,
        string $paymentMethod,
        float $amountPaid,
        float $changeAmount
    ) {
        parent::__construct('receipt');
        $this->receiptNumber = $receiptNumber;
        $this->cashierName = $cashierName;
        $this->date = $date;
        $this->items = $items;
        $this->subtotal = $subtotal;
        $this->tax = $tax;
        $this->grandTotal = $grandTotal;
        $this->paymentMethod = $paymentMethod;
        $this->amountPaid = $amountPaid;
        $this->changeAmount = $changeAmount;
    }
}
