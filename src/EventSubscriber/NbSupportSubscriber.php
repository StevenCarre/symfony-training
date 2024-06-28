<?php

namespace App\EventSubscriber;

use App\Repository\SupportRepository;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\ControllerEvent;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\Cache\ItemInterface;
use Twig\Environment;

class NbSupportSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private SupportRepository $supportRepository,
        private Environment $twig,
        private CacheInterface $cache,
    )
    {
    }

    public function onKernelController(ControllerEvent $event): void
    {
        $nbSupports = count($this->supportRepository->tousLesSupports());

        // ou bien, on le met en cache pour ne pas qu'une requête s'ajoute à chaque fois qu'on appelle le controller
        $nbSupportsCache = $this->cache->get('nbSupports', function (ItemInterface $item): string {
            $item->expiresAfter(3600);
            return count($this->supportRepository->tousLesSupports());
        });
        $this->twig->addGlobal('nbSupports', $nbSupportsCache);
    }

    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::CONTROLLER => 'onKernelController',
        ];
    }
}
