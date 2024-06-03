<?php

namespace App\DataFixtures;

use App\Domain\StatutParticipation;
use App\Entity\Adherent;
use App\Entity\Groupe;
use App\Entity\Participation;
use App\Entity\Seance;
use App\Entity\Support;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    const string OPTIMIST_LOISIR = "Optimist loisir";

    public function load(ObjectManager $manager): void
    {
        $optimist=new Support();
        $optimist->setNom("Optimist");
        $optimist->setDescription("Dériveur adapté aux enfants de 6 à 12 ans, l'Optimist est le support idéal pour débuter la voile.");
        $optimist->setSlug("optimist");
        $optimist->setNbPratiquants(1);
        $optimist->setAgeMinimum(6);
        $optimist->setPhoto("https://upload.wikimedia.org/wikipedia/commons/thumb/3/31/005-_Optimist_%28Loctudy_2012%29.jpg/1920px-005-_Optimist_%28Loctudy_2012%29.jpg");
        $manager->persist($optimist);

        $catamaran=new Support();
        $catamaran->setNom("Catamaran");
        $catamaran->setDescription("Le catamaran est un bateau à deux coques. Rapide et stable, il permet à ses deux équipiers d'avoir rapidement de bonnes sensations de vitesse.");
        $catamaran->setSlug("catamaran");
        $catamaran->setNbPratiquants(2);
        $catamaran->setAgeMinimum(12);
        $catamaran->setPhoto("https://upload.wikimedia.org/wikipedia/commons/d/d3/Hobie_Cat_16.jpg");
        $manager->persist($catamaran);

        $optiLoisir=new Groupe();
        $optiLoisir->setNom(self::OPTIMIST_LOISIR);
        $optiLoisir->setSupport($optimist);
        $manager->persist($optiLoisir);

        $grCataSamedi1=new Groupe();
        $grCataSamedi1->setNom("Catamaran débutant");
        $grCataSamedi1->setSupport($catamaran);
        $manager->persist($grCataSamedi1);

        $grCataSamedi2=new Groupe();
        $grCataSamedi2->setNom("Catamaran régate");
        $grCataSamedi2->setSupport($catamaran);
        $manager->persist($grCataSamedi2);

        $seanceOpti=new Seance();
        $seanceOpti->setGroupe($optiLoisir);
        $seanceOpti->setDebut((new \DateTimeImmutable())->add(new \DateInterval("P2D")));
        $manager->persist($seanceOpti);

        $seanceCata1_1=new Seance();
        $seanceCata1_1->setGroupe($grCataSamedi1);
        $seanceCata1_1->setDebut((new \DateTimeImmutable())->add(new \DateInterval("P21D")));
        $manager->persist($seanceCata1_1);

        $seanceCata1_2=new Seance();
        $seanceCata1_2->setGroupe($grCataSamedi1);
        $seanceCata1_2->setDebut((new \DateTimeImmutable())->add(new \DateInterval("P14D")));
        $manager->persist($seanceCata1_2);

        $seanceCata2_1=new Seance();
        $seanceCata2_1->setGroupe($grCataSamedi2);
        $seanceCata2_1->setDebut((new \DateTimeImmutable())->add(new \DateInterval("P21D")));
        $manager->persist($seanceCata2_1);

        $chloe=new Adherent();
        $chloe->setNom("Martin");
        $chloe->setPrenom("Chloé");
        $chloe->setGroupe($optiLoisir);
        $chloe->setEmail("chloe.martin@gmail.com");
        $manager->persist($chloe);

        $yassine=new Adherent();
        $yassine->setNom("Rezik");
        $yassine->setPrenom("Yassine");
        $yassine->setGroupe($optiLoisir);
        $yassine->setEmail("yassine.rezik@gmail.com");
        $manager->persist($yassine);

        $participationYassine=new Participation();
        $participationYassine->setAdherent($yassine);
        $participationYassine->setSeance($seanceOpti);
        $participationYassine->setStatut(StatutParticipation::present);
        $manager->persist($participationYassine);

        $manager->flush();
    }
}
