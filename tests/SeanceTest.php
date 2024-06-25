<?php

namespace App\Tests;

use App\DataFixtures\AppFixtures;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class SeanceTest extends WebTestCase
{
    use SymfoSailTestTrait;

    public function testMoniteurPeutConfirmerParticipation(): void
    {
        $client = $this->creerClientEnTantQue(AppFixtures::MONITEUR_EMAIL);

        // On va chercher une séance à venir
        $prochaineSeance = $this->getProchaineSeance(AppFixtures::OPTIMIST_LOISIR);

        // on visite la page de cette séance
        $crawler = $client->request('GET', '/seance/'.$prochaineSeance->getId());

        $this->assertResponseIsSuccessful();

        $lienConfirmation=$crawler->filter("ul li.adherent span.actions a")->selectLink('confirmer la présence')->link();

        $client->followRedirects(true);
        $client->click($lienConfirmation);
        $this->assertResponseIsSuccessful();
        $this->assertRouteSame("seance");
        $this->assertAnySelectorTextContains('.flash-success',"Participation confirmée !");

    }
    public function testMoniteurPeutInfirmerParticipation(): void
    {
        $client = $this->creerClientEnTantQue(AppFixtures::MONITEUR_EMAIL);

        // On va chercher une séance à venir
        $prochaineSeance = $this->getProchaineSeance(AppFixtures::OPTIMIST_LOISIR);

        // on visite la page de cette séance
        $crawler = $client->request('GET', '/seance/'.$prochaineSeance->getId());

        $this->assertResponseIsSuccessful();

        $lienConfirmation=$crawler->filter("ul li.adherent span.actions a")->selectLink('ne viendra pas')->link();

        $client->followRedirects(true);
        $client->click($lienConfirmation);
        $this->assertResponseIsSuccessful();
        $this->assertRouteSame("seance");
        $this->assertAnySelectorTextContains('.flash-success',"Absence confirmée");

    }
    public function testMembresMasquesSiNonConnecte(): void
    {
        $client = $this->createClient();

        // On va chercher une séance à venir
        $prochaineSeance = $this->getProchaineSeance(AppFixtures::OPTIMIST_LOISIR);

        // on visite la page de cette séance
        $crawler = $client->request('GET', '/seance/'.$prochaineSeance->getId());

        $this->assertResponseIsSuccessful();
        $this->assertSelectorNotExists('ul li.adherent');

    }
    public function testStatutParticipationMembresEstExposeSiConnecte(): void
    {
        $client = $this->creerClientEnTantQue(AppFixtures::ADHERENT_OPTI_EMAIL);

        // On va chercher une séance à venir
        $prochaineSeance = $this->getProchaineSeance(AppFixtures::OPTIMIST_LOISIR);

        // on visite la page de cette séance
        $crawler = $client->request('GET', '/seance/'.$prochaineSeance->getId());

        $this->assertResponseIsSuccessful();
        // Yassine a déjà confirmé sa présence (fixtures)
        $status=$crawler
            ->filterXPath("//li/span[contains(text(),'Yassine')]/following-sibling::span[contains(text(),'présence confirmée')]")
            ->first();

        $this->assertSame("✅ présence confirmée",$status->text());

    }
}
