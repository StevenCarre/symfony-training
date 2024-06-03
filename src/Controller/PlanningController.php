<?php

namespace App\Controller;

use App\Domain\StatutParticipation;
use App\Entity\Seance;
use App\Form\Type\SeanceType;
use App\Repository\GroupeRepository;
use App\Repository\SeanceRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class PlanningController extends AbstractController
{
    #[Route('/symfosail/planning', name: 'planning_ecole')]
    public function index(GroupeRepository $groupeRepository): Response
    {
        $groupes=$groupeRepository->findAll();
        return $this->render('planning/index.html.twig', [
            'groupes'=>$groupes,
        ]);
    }
    #[Route('/symfosail/mon-planning', name: 'mon_planning')]
    public function monPlanning(): Response
    {
        // Il faut savoir :
        // - qui est l'utilisateur connecté
        // - quel est le groupe auquel il appartient
        // - quelles sont les séances de ce groupe
        // - pour chaque séance, quel est le statut de participation de l'utilisateur


        return $this->render('planning/mon-planning.html.twig', [
        ]);
    }
    #[Route('/symfosail/planning/ajouter-seance', name: 'planning_ajout_seance')]
    public function ajoutSeance(Request $request,EntityManagerInterface $entityManager): Response
    {
        $seance=new Seance();
        $form = $this->createForm(SeanceType::class, $seance)
            ->add('submit',SubmitType::class,[
                'label'=>'Ajouter cette séance',
                'attr'=>['class'=>'border p-4 '],
            ])
        ;

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($seance);
            $entityManager->flush();
            $this->addFlash('success','La séance a bien été ajoutée');
            return $this->redirectToRoute('planning_ecole');
        }

        return $this->render('planning/ajout-seance.html.twig', [
            'form'=>$form,
        ]);
    }
}
