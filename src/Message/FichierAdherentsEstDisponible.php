<?php

namespace App\Message;

readonly class FichierAdherentsEstDisponible
{
    public function __construct(public string $newFilename)
    {
    }
}
