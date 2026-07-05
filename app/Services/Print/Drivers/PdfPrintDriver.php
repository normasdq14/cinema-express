<?php

namespace App\Services\Print\Drivers;

use App\Services\Print\PrintServiceInterface;
use App\Print\DTO\PrintDTO;
use App\Print\Renderer\PrintRendererInterface;

class PdfPrintDriver implements PrintServiceInterface
{
    public function print(PrintDTO $dto, PrintRendererInterface $renderer): string
    {
        // Renders an HTML string via Renderer
        $html = $renderer->render($dto);
        
        $options = new \Dompdf\Options();
        $options->set('isRemoteEnabled', false);
        $options->set('isHtml5ParserEnabled', true);
        
        $dompdf = new \Dompdf\Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        
        // Return raw pdf bytes
        return $dompdf->output();
    }
}
