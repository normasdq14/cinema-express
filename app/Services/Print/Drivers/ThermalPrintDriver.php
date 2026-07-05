<?php

namespace App\Services\Print\Drivers;

use App\Services\Print\PrintServiceInterface;
use App\Print\DTO\PrintDTO;
use App\Print\Renderer\PrintRendererInterface;

class ThermalPrintDriver implements PrintServiceInterface
{
    public function print(PrintDTO $dto, PrintRendererInterface $renderer): string
    {
        // For Thermal, the transport could send bytes directly to an IP printer or USB port.
        // For now, returning a mock raw string or utilizing a library like mike42/escpos-php
        $rawBytes = $renderer->render($dto);
        // send_to_printer($rawBytes);
        return $rawBytes;
    }
}
