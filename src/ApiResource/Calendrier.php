<?php

namespace App\ApiResource;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use App\Api\Provider\CalendrierProvider;

#[ApiResource(
    operations: [
        new Get(
            provider: CalendrierProvider::class
        ),
    ],
    normalizationContext: ['groups' => ['calendrier']]
)]
class Calendrier
{
    public function __construct(
        private $id,
        private $groupes,
    )
    {
    }

    public function getId(): int
 {
     return 2024;
 }
}
