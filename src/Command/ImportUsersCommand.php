<?php

namespace App\Command;

use App\Message\FichierAdherentsEstDisponible;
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
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Scheduler\Attribute\AsPeriodicTask;

#[AsPeriodicTask('1 day', schedule: 'adherents')]
#[AsCommand(
    name: 'importUsers',
    description: 'Add a short description for your command',
)]
class ImportUsersCommand extends Command
{
    public function __construct(
        private AdherentsImporter $adherentsImporter,
        private MessageBusInterface $messageBus
    )
    {
        parent::__construct();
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

        if ($excelPath) {
            $io->note(sprintf('Vous souhaitez importer : %s', $excelPath));
            $this->messageBus->dispatch(new FichierAdherentsEstDisponible($excelPath));
        }

//        if ($input->getOption('option1')) {
//            // ...
//        }

        $io->success('Utilisateurs importés.');

        return Command::SUCCESS;
    }
}
