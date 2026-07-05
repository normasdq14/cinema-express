<?php

namespace App\Print\Renderer;

use App\Print\DTO\PrintDTO;
use App\Print\DTO\ReceiptPrintDTO;

class HtmlReceiptRenderer implements PrintRendererInterface
{
    public function render(PrintDTO $dto): string
    {
        if (!$dto instanceof ReceiptPrintDTO) {
            throw new \InvalidArgumentException("Expected ReceiptPrintDTO");
        }

        return view('print/html/receipt', ['dto' => $dto]);
    }
}
