<?php

namespace App\MessageHandler;

use App\Message\ScannerRepertoireFTPAdherents;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
class ScannerRepertoireFTPAdherentsHandler
{
    public function __construct()
    {
    }

    public function __invoke(ScannerRepertoireFTPAdherents $message)
    {
        // traitement des fichiers du répertoire
        dump((new \DateTimeImmutable())->format('H:i:s') . "($message->date)");
    }
}
