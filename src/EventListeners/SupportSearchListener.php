<?php

namespace App\EventListeners;

use App\Entity\Support;
use Doctrine\Bundle\DoctrineBundle\Attribute\AsDoctrineListener;
use Doctrine\ORM\Event\PostPersistEventArgs;
use Doctrine\ORM\Events;
use Meilisearch\Client;
use Symfony\Component\Serializer\SerializerInterface;

#[AsDoctrineListener(Events::postPersist, 500, 'default')]
class SupportSearchListener
{
    private Client $client;

    public function __construct(private SerializerInterface $serializer)
    {
        $this->client = new Client('http://search:7700');
    }

    public function postPersist(PostPersistEventArgs $args)
    {
        // vérifier que je manipule un support
        $support = $args->getObject();
        if ($support instanceof Support) {
           //alimenter l'index de meilisearch
            $this->client->index('supports')->updateDocuments([
                json_decode($this->serializer->serialize($support, 'json'))
            ]);
        }
    }
}
