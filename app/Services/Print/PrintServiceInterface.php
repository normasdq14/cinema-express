<?php

namespace App\Services\Print;

use App\Print\DTO\PrintDTO;
use App\Print\Renderer\PrintRendererInterface;

interface PrintServiceInterface
{
    /**
     * Print a document by delegating rendering to the provided renderer.
     * The driver only handles the transport of the rendered string.
     */
    public function print(PrintDTO $dto, PrintRendererInterface $renderer): string;
}
