<?php

namespace App\Services\Print\Drivers;

use App\Services\Print\PrintServiceInterface;
use App\Print\DTO\PrintDTO;
use App\Print\Renderer\PrintRendererInterface;

class HtmlPrintDriver implements PrintServiceInterface
{
    public function print(PrintDTO $dto, PrintRendererInterface $renderer): string
    {
        // For HTML, the transport is simply returning the rendered HTML string to the browser
        return $renderer->render($dto);
    }
}
