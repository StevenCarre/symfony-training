<?php

namespace App\DataFixtures;

use App\Domain\StatutParticipation;
use App\Entity\Adherent;
use App\Entity\Groupe;
use App\Entity\Participation;
use App\Entity\Seance;
use App\Entity\Support;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Meilisearch\Client;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    const string OPTIMIST_LOISIR = "Optimist loisir";
    const string ADHERENT_OPTI_EMAIL = "chloe@test.com";
    const string MONITEUR_EMAIL = "moniteur@symfosail.com";
    const string MOT_DE_PASSE_GENERIQUE = "123456";

    public function __construct(private UserPasswordHasherInterface $passwordHasher)
    {
        $this->client = new Client('http://search:7700');
    }

    public function load(ObjectManager $manager): void
    {
        $this->client->index("supports")->deleteAllDocuments();

        $optimist = new Support();
        $optimist->setNom("Optimist");
        $optimist->setDescription("Dériveur adapté aux enfants de 6 à 12 ans, l'Optimist est le support idéal pour débuter la voile.");
        $optimist->setSlug("optimist");
        $optimist->setNbPratiquants(1);
        $optimist->setAgeMinimum(6);
        $optimist->setPhoto("https://upload.wikimedia.org/wikipedia/commons/thumb/3/31/005-_Optimist_%28Loctudy_2012%29.jpg/1920px-005-_Optimist_%28Loctudy_2012%29.jpg");
        $manager->persist($optimist);

        $catamaran = new Support();
        $catamaran->setNom("Catamaran");
        $catamaran->setDescription("Le catamaran est un bateau à deux coques. Rapide et stable, il permet à ses deux équipiers d'avoir rapidement de bonnes sensations de vitesse.");
        $catamaran->setSlug("catamaran");
        $catamaran->setNbPratiquants(2);
        $catamaran->setAgeMinimum(12);
        $catamaran->setPhoto("https://upload.wikimedia.org/wikipedia/commons/d/d3/Hobie_Cat_16.jpg");
        $manager->persist($catamaran);

        $laser = new Support();
        $laser->setNom("Laser");
        $laser->setDescription("Dériveur monoplace, technique et sportif, le Laser est une série olympique.");
        $laser->setSlug("laser");
        $laser->setNbPratiquants(1);
        $laser->setAgeMinimum(15);
        $laser->setPhoto("https://upload.wikimedia.org/wikipedia/commons/thumb/7/70/Laser_standard_176548.jpg/1280px-Laser_standard_176548.jpg");
        $manager->persist($laser);

        $plancheAVoile = new Support();
        $plancheAVoile->setNom("Planche à voile");
        $plancheAVoile->setDescription("La planche à voile est un support de glisse très ludique, qui peut s'adapter à tous les niveaux de pratique.");
        $plancheAVoile->setSlug("planche-a-voile");
        $plancheAVoile->setNbPratiquants(1);
        $plancheAVoile->setAgeMinimum(12);
        $plancheAVoile->setPhoto("https://www.wave-school.com/wp-content/uploads/2016/03/windsurf-vendee.jpeg");
        $manager->persist($plancheAVoile);

        $grOptiLoisir = new Groupe();
        $grOptiLoisir->setNom(self::OPTIMIST_LOISIR);
        $grOptiLoisir->setSupport($optimist);
        $manager->persist($grOptiLoisir);

        $grCataSamedi1 = new Groupe();
        $grCataSamedi1->setNom("Catamaran débutant");
        $grCataSamedi1->setSupport($catamaran);
        $manager->persist($grCataSamedi1);

        $grCataSamedi2 = new Groupe();
        $grCataSamedi2->setNom("Catamaran régate");
        $grCataSamedi2->setSupport($catamaran);
        $manager->persist($grCataSamedi2);

        $seanceOpti = new Seance();
        $seanceOpti->setGroupe($grOptiLoisir);
        $seanceOpti->setDebut((new \DateTimeImmutable())->add(new \DateInterval("P2D"))->setTime(14, 0));
        $manager->persist($seanceOpti);

        $seanceCata1_1 = new Seance();
        $seanceCata1_1->setGroupe($grCataSamedi1);
        $seanceCata1_1->setDebut((new \DateTimeImmutable())->add(new \DateInterval("P21D"))->setTime(14, 0));
        $manager->persist($seanceCata1_1);

        $seanceOpti2 = new Seance();
        $seanceOpti2->setGroupe($grOptiLoisir);
        $seanceOpti2->setDebut((new \DateTimeImmutable())->add(new \DateInterval("P14D"))->setTime(10, 30));
        $manager->persist($seanceOpti2);

        $seanceCata2_1 = new Seance();
        $seanceCata2_1->setGroupe($grCataSamedi2);
        $seanceCata2_1->setDebut((new \DateTimeImmutable())->add(new \DateInterval("P21D"))->setTime(10, 30));
        $manager->persist($seanceCata2_1);

        $chloe = new Adherent();
        $chloe->setNom("Martin");
        $chloe->setPrenom("Chloé");
        $chloe->setGroupe($grOptiLoisir);
        $chloe->setEmail(self::ADHERENT_OPTI_EMAIL);
        $manager->persist($chloe);

        $yassine = new Adherent();
        $yassine->setNom("Rezik");
        $yassine->setPrenom("Yassine");
        $yassine->setGroupe($grOptiLoisir);
        $yassine->setEmail("yassine.rezik@gmail.com");
        $manager->persist($yassine);

        $participationYassine = new Participation();
        $participationYassine->setAdherent($yassine);
        $participationYassine->setSeance($seanceOpti);
        $participationYassine->setStatut(StatutParticipation::present);
        $manager->persist($participationYassine);

        $moniteur = new User();
        $moniteur->setEmail(self::MONITEUR_EMAIL);
        $moniteur->setRoles(["ROLE_ADMIN"]);
        $moniteur->setPassword($this->passwordHasher->hashPassword($moniteur, self::MOT_DE_PASSE_GENERIQUE));
        $manager->persist($moniteur);

        $chloeUser = new User();
        $chloeUser->setEmail(self::ADHERENT_OPTI_EMAIL);
        $chloeUser->setRoles(["ROLE_ADHERENT"]);
        $chloeUser->setAdherent($chloe);
        $chloeUser->setPassword($this->passwordHasher->hashPassword($chloeUser, self::MOT_DE_PASSE_GENERIQUE));
        $manager->persist($chloeUser);

        $manager->flush();
    }
}
