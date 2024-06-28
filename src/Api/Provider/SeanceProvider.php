<?php

namespace App\Api\Provider;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Api\DTO\SeanceDTO;
use App\Entity\Seance;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

class SeanceProvider implements ProviderInterface
{

    public function __construct(
//        private SeanceRepository $seanceRepository,
        #[AutoWire(service: 'api_platform.doctrine.orm.state.collection_provider')]
        private ProviderInterface $collectionProvider
    )
    {
    }

    public function provide(Operation $operation, array $uriVariables = [], array $context = []): object|array|null
    {
        $lesSeancesOutput = array();
        /** @var Seance[] $listeSeances */
//        $listeSeances = $this->seanceRepository->findAll();
        // ou bien, on utilise le providerinterface de SF qui sait paginer etc
        $listeSeances = $this->collectionProvider->provide($operation, $uriVariables, $context);
        foreach ($listeSeances as $seance) {
            $lesSeancesOutput[] = new SeanceDTO(
                $seance->getGroupe()->getNom(),
                $seance->getGroupe()->getSupport()->getNom(),
                $seance->getDebut(),
            );
        }
        return $lesSeancesOutput;
    }
}
