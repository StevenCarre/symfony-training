<?php

namespace App\Repository;

use Meilisearch\Client;
use Symfony\Component\DependencyInjection\Attribute\AsAlias;

class MeiliSupportRepository implements SupportRepository
{
    private Client $client;

    public function __construct()
    {
        $this->client = new Client('http://search:7700');
    }
    public function tousLesSupports(): array
    {
            return $this->client->index('supports')->search('')->getHits();
    }

    public function rechercherParTerme(string $q)
    {
        return $this->client->index('supports')->search($q)->getHits();
    }
}
