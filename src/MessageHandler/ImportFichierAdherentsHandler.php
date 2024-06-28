<?php

namespace App\MessageHandler;

use App\Message\FichierAdherentsEstDisponible;
use App\Utils\AdherentsImporter;
use App\Utils\LecteurExcel;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
class ImportFichierAdherentsHandler
{
    public function __construct(
        private LecteurExcel    $excelReader,
        #[Autowire(param: 'adherents.import.dir')]
        private readonly string $adherentsImportDir,
        private readonly AdherentsImporter $adherentsImporter
    )
    {
    }

    public function __invoke(FichierAdherentsEstDisponible $message)
    {
        foreach ($this->excelReader->getLignes($this->adherentsImportDir.DIRECTORY_SEPARATOR.$message->newFilename) as $index => $adherentData) {
            $adherent = $this->adherentsImporter->creerAdherent($adherentData);
            $this->adherentsImporter->importAdherent($adherent);
        }
    }
}
