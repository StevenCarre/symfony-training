<?php

namespace App\Utils;

use App\Entity\Adherent;
use Doctrine\ORM\EntityManagerInterface;

class AdherentsImporterDoctrine implements AdherentsImporter
{
    public function __construct(private EntityManagerInterface $entityManager)
    {
    }

    public function importAdherent(Adherent $adherent): void
    {
        $this->entityManager->persist($adherent);
        $this->entityManager->flush();
    }

    public function creerAdherent(mixed $adherentData): Adherent
    {
        $adherent = new Adherent();
        $adherent->setNom($adherentData[0]);
        $adherent->setPrenom($adherentData[1]);
        $adherent->setEmail($adherentData[2]);

        return $adherent;
    }
}
