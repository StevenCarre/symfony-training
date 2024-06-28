<?php

namespace App\Tests;

use App\DataFixtures\AppFixtures;
use App\Repository\GroupeRepository;
use App\Repository\SeanceRepository;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class GroupesTest extends KernelTestCase
{
    public function testSomething(): void
    {
        $kernel = self::bootKernel();

        $groupeRepository = static::getContainer()->get(GroupeRepository::class);
        $seanceRepository = static::getContainer()->get(SeanceRepository::class);

        $this->assertSame('test', $kernel->getEnvironment());
        // $routerService = static::getContainer()->get('router');
        // $myCustomService = static::getContainer()->get(CustomService::class);
        $optisGroupe = $groupeRepository->findOneBy(['nom' => AppFixtures::OPTIMIST_LOISIR]);
        $seances = $seanceRepository->findProchainesPourGroupe($optisGroupe);
        $this->assertCount(2, $seances);
        $seance1 = $seances[0];
        $seance2 = $seances[1];

        $this->assertEquals('14:00', $seance1->getDebut()->format('H:i'));
        $this->assertEquals('10:30', $seance2->getDebut()->format('H:i'));
    }
}
