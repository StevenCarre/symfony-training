<?php

namespace App\Tests;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class HomeAnonymeTest extends WebTestCase
{
    use SymfoSailTestTrait;

    public function testHomeAfficheUnMessageDeBienvenue(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('h1', 'Bienvenue');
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
    public function testHomeComporteLienVersConnexion(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/');

        $this->assertResponseIsSuccessful();
        $this->assertAnySelectorTextContains('a[href="/login"]', 'Connexion');
    }

}
