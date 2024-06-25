<?php

namespace App\Tests;

use App\DataFixtures\AppFixtures;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class HomeAdherentTest extends WebTestCase
{
    use SymfoSailTestTrait;

    public function testSiAdherentHomeComporteLienVersMonPlanning(): void
    {
        $client = $this->creerClientEnTantQue(AppFixtures::ADHERENT_OPTI_EMAIL);
        $crawler = $client->request('GET', '/');

        $this->assertResponseIsSuccessful();
        $this->assertAnySelectorTextContains('ul li a', 'Mon planning personnel');
    }
    public function testSiAdherentHomePermetPrevenirAbsence(): void
    {
        $client = $this->creerClientEnTantQue(AppFixtures::ADHERENT_OPTI_EMAIL);
        $crawler = $client->request('GET', '/');

        $this->assertResponseIsSuccessful();
        $this->assertAnySelectorTextContains('ul li a', 'Prévenir d’une absence');
    }
}
