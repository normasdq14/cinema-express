<?php

namespace App\Services;

use App\Services\Print\Drivers\HtmlPrintDriver;
use App\Services\Print\Drivers\PdfPrintDriver;
use App\Services\Print\Drivers\ThermalPrintDriver;
use App\Services\Print\PrintServiceInterface;

class PrintService extends BaseService
{
    /**
     * Factory method to get the requested print driver.
     * 
     * @param string $driverType 'html', 'thermal', or 'pdf'
     * @return PrintServiceInterface
     */
    public static function getDriver(string $driverType = 'html'): PrintServiceInterface
    {
        switch (strtolower($driverType)) {
            case 'thermal':
                return new ThermalPrintDriver();
            case 'pdf':
                return new PdfPrintDriver();
            case 'html':
            default:
                return new HtmlPrintDriver();
        }
    }
}
