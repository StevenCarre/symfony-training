<?php

namespace App\Controller;

use App\Entity\Seance;
use App\Entity\User;
use App\Form\Type\SeanceType;
use App\Repository\GroupeRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class PlanningController extends AbstractController
{
    #[Route('/planning', name: 'planning_ecole')]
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
        /** @var User $user */
        $user=$this->getUser();
        $adherent = $user->getAdherent();

        // TODO: améliorer ça avec une requête dans le repository ?
        $groupe= $adherent->getGroupe();
        $seances=$groupe->getSeances();
        $participations=[];
        foreach($seances as $seance)
        {
            $participation=$seance->getParticipation($adherent);
            $participations[$seance->getId()]=$participation;
        }

        return $this->render('planning/mon-planning.html.twig', [
            'seances'=>$seances,
            'participations'=>$participations,
        ]);
    }
    #[Route('/admin/planning/ajouter-seance', name: 'planning_ajout_seance')]
    public function ajoutSeance(Request $request,EntityManagerInterface $entityManager): Response
    {
        $seance=new Seance();
        $form = $this->createForm(SeanceType::class, $seance)
            ->add('submit',SubmitType::class,[
                'label'=>'Ajouter cette séance',
                'attr'=>['class'=>'border p-2 my-2 inline-block border-black'],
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
