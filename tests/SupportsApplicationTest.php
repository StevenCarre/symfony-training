<?php

namespace App\Tests;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class SupportsApplicationTest extends WebTestCase
{
    public function testListeSupportsEstDisponible(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/supports');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('h1', 'Découvrez nos supports');
        $this->assertSelectorExists('ul.supports');
    }
    public function testDetailSupportsEstDisponible(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/supports/optimist');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('h1', 'Optimist');
        $this->assertAnySelectorTextContains('li', 'Nombre de pratiquants à bord : 1');
        $this->assertAnySelectorTextContains('li', 'Age minimum : 6 ans');
    }

}
