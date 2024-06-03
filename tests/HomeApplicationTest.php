<?php

namespace App\Tests;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class HomeApplicationTest extends WebTestCase
{
    public function testHomeAfficheUnMessageDeBienvenue(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('h1', 'Bienvenue dans votre espace adhérent');
    }
    public function testHomeComporteLienVersListeSupports(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/');

        $this->assertResponseIsSuccessful();
        $this->assertAnySelectorTextContains('ul li a', 'Les supports disponibles');
    }
    public function testHomeComporteLienVersPlanningGeneral(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/');

        $this->assertResponseIsSuccessful();
        $this->assertAnySelectorTextContains('ul li a', 'Le planning de l’école');
    }
    public function testHomeComporteLienVersMonPlanning(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/');

        $this->assertResponseIsSuccessful();
        $this->assertAnySelectorTextContains('ul li a', 'Mon planning personnel');
    }
    public function testHomePermetPrevenirAbsence(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/');

        $this->assertResponseIsSuccessful();
        $this->assertAnySelectorTextContains('ul li a', 'Prévenir d’une absence');
    }
}
