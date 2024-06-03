<?php

namespace App\Tests;

use App\DataFixtures\AppFixtures;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class SeanceTest extends WebTestCase
{
    use SymfoSailTestTrait;

    public function testMoniteurPeutConfirmerParticipation(): void
    {
        $client = static::createClient();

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
        $client = static::createClient();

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
        $this->assertAnySelectorTextContains('.flash-success',"Ne viendra pas !");

    }
    public function testStatutParticipationEstExpose(): void
    {
        $client = static::createClient();

        // On va chercher une séance à venir
        $prochaineSeance = $this->getProchaineSeance(AppFixtures::OPTIMIST_LOISIR);

        // on visite la page de cette séance
        $crawler = $client->request('GET', '/seance/'.$prochaineSeance->getId());

        $this->assertResponseIsSuccessful();
        // Yassine a déjà confirmé sa présence (fixtures)
           //dd($crawler->filterXPath("//li.adherent[contains(text(),'Yassine')]"));
        $status=$crawler
            ->filterXPath("//li[contains(text(),'Yassine')]")
            ->filter("span.statut")
            ->first();

        $this->assertSame("✅ présence confirmée",$status->text());

    }
}
