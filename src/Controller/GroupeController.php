<?php

namespace App\Controller;

use App\Entity\Groupe;
use App\Repository\SeanceRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class GroupeController extends AbstractController
{
    #[Route('/groupe/{groupe}', name: 'groupe')]
    public function groupe(Groupe $groupe,SeanceRepository $seanceRepository): Response
    {
        $seancesGroupe=$seanceRepository->findProchainesPourGroupe($groupe);
        return $this->render('planning/seances-groupe.html.twig', [
            'groupe' => $groupe,
            'seances'=>$seancesGroupe,
        ]);
    }
}
