<?php

namespace App\Api\DTO;

readonly class SeanceDTO
{
    public function __construct(
        public string $groupe,
        public string $support,
        public \DateTimeImmutable $debut,
    )
    {
    }
}
