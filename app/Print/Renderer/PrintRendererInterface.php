<?php

namespace App\Print\Renderer;

use App\Print\DTO\PrintDTO;

interface PrintRendererInterface
{
    /**
     * Render the given DTO into a string format (HTML, ESC/POS, etc)
     */
    public function render(PrintDTO $dto): string;
}
