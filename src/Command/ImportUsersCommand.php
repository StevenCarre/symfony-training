<?php

namespace App\Command;

use App\Utils\AdherentsImporter;
use App\Utils\LecteurExcel;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Helper\ProgressIndicator;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'importUsers',
    description: 'Add a short description for your command',
)]
class ImportUsersCommand extends Command
{
    public function __construct(private AdherentsImporter $adherentsImporter, private LecteurExcel $excelReader)
    {
        parent::__construct();
        $this->excelReader = $excelReader;
    }

    protected function configure(): void
    {
        $this
            ->addArgument('excelPath', InputArgument::REQUIRED, 'Chemin du fichier à importer')
//            ->addOption('option1', null, InputOption::VALUE_NONE, 'Option description')
        ;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $excelPath = $input->getArgument('excelPath');

        $progressIndicator = new ProgressIndicator($output);

        if ($excelPath) {
            $io->note(sprintf('Vous souhaitez importer : %s', $excelPath));
            $progressIndicator->start('Importation commencée');
            foreach ($this->excelReader->getLignes($excelPath) as $index => $adherentData) {
                $adherent = $this->adherentsImporter->creerAdherent($adherentData);
                $io->note(sprintf('Import de : %s', $adherent->getNom()));
                $this->adherentsImporter->importAdherent($adherent);
                $nbLignes = $index + 1;
                $progressIndicator->setMessage("$nbLignes adhérents traités \n");
            }
            $progressIndicator->finish('Terminé');
        }

//        if ($input->getOption('option1')) {
//            // ...
//        }

        $io->success('Utilisateurs importés.');

        return Command::SUCCESS;
    }
}
