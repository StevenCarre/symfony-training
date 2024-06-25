<?php

namespace App\Tests;

use App\DataFixtures\AppFixtures;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class PlanningTest extends WebTestCase
{
    use SymfoSailTestTrait;

    private \IntlDateFormatter $formatter;

    protected function setUp(): void
    {
        $this->formatter=new \IntlDateFormatter(locale:'fr_FR',pattern: "cccc d LLLL 'à' H'h'mm");
    }

    public function testPlanningEstDisponible(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/planning');
        $seance = $this->getProchaineSeance(AppFixtures::OPTIMIST_LOISIR);

        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('h1', "Le planning de l’école");
        $this->assertAnySelectorTextContains('h2', 'Optimist loisir');
        $this->assertAnySelectorTextContains('li', $this->formatter->format($seance->getDebut()));
        $this->assertAnySelectorTextContains('li a', 'détail de la séance');
    }
    public function testplanningExposeLiensVersSeances(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/planning');

        $this->assertResponseIsSuccessful();
        $lienSeance=$crawler->selectLink('détail de la séance')->link();

        $client->click($lienSeance);

        $this->assertResponseIsSuccessful();
        $this->assertRouteSame("seance");
        $this->assertAnySelectorTextContains('h1', 'Séance "'.AppFixtures::OPTIMIST_LOISIR.'" du');

    }
    public function testSiAdminLienAjoutDeSeanceEstDisponible()
    {
        $client = $this->creerClientEnTantQue(AppFixtures::MONITEUR_EMAIL);
        $crawler = $client->request('GET', '/planning');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('a[href="/admin/planning/ajouter-seance"]');

    }
    public function testAdministrateurPeutAjouterUneSeance()
    {
        $client = $this->creerClientEnTantQue(AppFixtures::MONITEUR_EMAIL);

        $groupeOptis=$this->getGroupe(AppFixtures::OPTIMIST_LOISIR);

        $crawler = $client->request('GET', '/admin/planning/ajouter-seance');
        $this->assertResponseIsSuccessful();

        // On forge la date de la séance à ajouter : dans une semaine
        $debut = (new \DateTimeImmutable())->add(new \DateInterval("P7D"));

        // On vérifie qu'il n'y a pas de séance à cette date
        $this->assertSelectorTextNotContains('li', $this->formatter->format($debut));


        // On remplit le formulaire d'ajout avec le goupe Opti Loisir et la date
        $formSeance=$crawler->selectButton('Ajouter cette séance')->form([
            'seance[debut]'=> $debut->format("Y-m-d H:i"),
            'seance[groupe]'=>$groupeOptis->getId(),
        ]);

        // On soumet le formulaire
        $client->submit($formSeance);
        $client->followRedirect();
        $this->assertRouteSame("planning_ecole");

        // s'assure de la présence du message de confirmation dans la page
        $this->assertAnySelectorTextContains('.flash-success',"La séance a bien été ajoutée");
        // vérifie que la nouvelle date est dans le planning
        $this->assertAnySelectorTextContains('li', $this->formatter->format($debut));

    }

}
