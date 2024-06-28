<?php

namespace App\Controller;

use App\Entity\Support;
use App\Repository\SupportRepository;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\Routing\Attribute\Route;

class SupportsController extends AbstractController
{
    #[Route('/supports', name: 'supports',methods: ["GET"])]
    public function index(
        SupportRepository    $supportRepository,
        #[MapQueryParameter] ?string $q,
    ): Response
    {
        if($q){
            $supports = $supportRepository->rechercherParTerme($q);
        }else{
            $supports = $supportRepository->tousLesSupports();
        }

        return $this->render('supports/index.html.twig', [
            'supports' => $supports,
        ]);
    }
    #[Route('/supports/{slug}', name: 'support_detail')]
    public function support(
        #[MapEntity(mapping: ['slug'=>'slug'])] Support $support
    ): Response
    {
        return $this->render('supports/detail.html.twig', [
            'support' => $support,
        ]);
    }
}
