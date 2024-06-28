<?php

namespace App\Api\DTO;

class ImportRequestDTO
{
    public \DateTimeImmutable $date;
    public function __construct()
    {
        $this->date = new \DateTimeImmutable();
    }
}
