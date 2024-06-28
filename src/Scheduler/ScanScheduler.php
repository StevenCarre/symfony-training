<?php

namespace App\Scheduler;

use App\Message\ScannerRepertoireFTPAdherents;
use Symfony\Component\Scheduler\Attribute\AsSchedule;
use Symfony\Component\Scheduler\RecurringMessage;
use Symfony\Component\Scheduler\Schedule;
use Symfony\Component\Scheduler\ScheduleProviderInterface;
use Symfony\Contracts\Cache\CacheInterface;

#[AsSchedule('adherents')]
class ScanScheduler implements ScheduleProviderInterface
{
    public function __construct(private CacheInterface $cache)
    {
    }

    public function getSchedule(): Schedule
    {
        return (new Schedule())
            ->add(RecurringMessage::every(
                '5 second',
                new ScannerRepertoireFTPAdherents((new \DateTimeImmutable())->format('H:i:s')),
                (new \DateTimeImmutable())->setTime(11, 00)),
            )
            ->stateful($this->cache) //si plusieurs workers en meme temps, ne pas exécuter n fois le handler
            ;
    }
}
