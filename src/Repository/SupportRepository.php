<?php

namespace App\Repository;

use Symfony\Component\DependencyInjection\Attribute\AsAlias;


interface SupportRepository
{
    public function rechercherParTerme(string $q);

    public function tousLesSupports(): array;
}
