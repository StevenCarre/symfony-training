<?php

namespace App\Controller;

use App\Api\DTO\ImportRequestDTO;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

class AdherentsImportController extends AbstractController
{

    public function __construct(
        #[Autowire(param: 'adherents.import.dir')]
        private string $adherentsImportDir
    )
    {
    }

    public function __invoke(Request $request)
    {
        // je récupère le fichier
        $uploadedFile = $request->files->get('file');
        // Validation
        if (!$uploadedFile) {
            throw new BadRequestHttpException('"File" is required');
        }
        if ($uploadedFile->guessExtension() !== 'xlsx') {
            throw new BadRequestHttpException('File invalid. Please provide xlsx file');
        }
        // Déplacer le fichier vers le répertoire de stockage prévu
        $newFilename = uniqid() . '.' . $uploadedFile->guessExtension();
        $uploadedFile->move($this->adherentsImportDir, $newFilename);

        // renvoyer une réponse pour confirmer
        return new ImportRequestDTO();
    }
}
