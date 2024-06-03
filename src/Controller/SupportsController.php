<?php

namespace App\Controller;

use App\Entity\Support;
use App\Repository\SupportRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class SupportsController extends AbstractController
{
    #[Route('/supports', name: 'supports')]
    public function index(SupportRepository $supportRepository): Response
    {
        return $this->render('supports/index.html.twig', [
            'supports' => $supportRepository->findAll(),
        ]);
    }
    #[Route('/supports/{slug}', name: 'support_detail')]
    public function support(Support $support): Response
    {
        return $this->render('supports/detail.html.twig', [
            'support' => $support,
        ]);
    }
}
