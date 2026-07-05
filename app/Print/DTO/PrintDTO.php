<?php

namespace App\Print\DTO;

abstract class PrintDTO
{
    public string $type;
    
    public function __construct(string $type)
    {
        $this->type = $type;
    }
}
