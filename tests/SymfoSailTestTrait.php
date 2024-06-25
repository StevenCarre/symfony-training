<?php

namespace App\Tests;

use App\Repository\GroupeRepository;
use App\Repository\SeanceRepository;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;

trait SymfoSailTestTrait
{
    private function getProchaineSeance(string $nomGroupe): mixed
    {
        $container = static::getContainer();
        /** @var SeanceRepository $seanceRepo */
        $seanceRepo = $container->get(SeanceRepository::class);

        return $seanceRepo->findProchainesPourGroupe($this->getGroupe($nomGroupe))[0];
    }

    private function getGroupe(string $nomGroupe)
    {
        $container = static::getContainer();
        /** @var GroupeRepository $seanceRepo */
        $groupeRepo = $container->get(GroupeRepository::class);
        $optiGr = $groupeRepo->findOneBy(["nom" => $nomGroupe]);
        return $optiGr;
    }

    private function creerClientEnTantQue(string $login): KernelBrowser
    {
        $client = static::createClient();

        /** @var UserRepository $userRepo */
        $userRepo = $client->getContainer()->get(UserRepository::class);
        $client->loginUser($userRepo->findOneBy(["email" => $login]));

        return $client;
    }
}
