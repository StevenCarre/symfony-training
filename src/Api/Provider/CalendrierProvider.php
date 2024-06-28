<?php

namespace App\Api\Provider;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\ApiResource\Calendrier;
use App\Repository\GroupeRepository;

readonly class CalendrierProvider implements ProviderInterface
{
    public function __construct(private GroupeRepository $groupesRepository)
    {
    }

    public function provide(Operation $operation, array $uriVariables = [], array $context = []): object|array|null
    {
        $groupes = $this->groupesRepository->findAll();
        $calendrier = new Calendrier(2024, $groupes);

        return $calendrier;
    }
}
