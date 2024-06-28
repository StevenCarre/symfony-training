<?php

namespace App\Utils;

use App\Entity\Adherent;

interface AdherentsImporter
{
    public function importAdherent(Adherent $adherent): void;
    public function creerAdherent(mixed $adherentData): Adherent;
}
