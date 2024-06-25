<?php

namespace App\Controller;

use App\Domain\StatutParticipation;
use App\Entity\Adherent;
use App\Entity\Groupe;
use App\Entity\Participation;
use App\Entity\Seance;
use App\Repository\ParticipationRepository;
use App\Repository\SeanceRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class SeanceController extends AbstractController
{
    #[Route('/seance/{id}', name: 'seance')]
    public function index(Seance $seance): Response
    {
        // On enrichit la lite des membres avec leur statut de participation
        $membresGroupe = [];
        foreach($seance->getGroupe()->getAdherents() as $adherent)
        {
            $participation = $seance->getParticipation($adherent);
            $membresGroupe[] = [
                "adherent"=>$adherent,
                "participation"=> $participation // null si pas de participation
            ];
        }
        return $this->render('seance/index.html.twig', [
            'seance' => $seance,
            'membresGroupe'=>$membresGroupe,
        ]);
    }
    #[Route('/groupe/{groupe}', name: 'groupe')]
    public function seancesGroupe(Groupe $groupe,SeanceRepository $seanceRepository): Response
    {
        $seancesGroupe=$seanceRepository->findProchainesPourGroupe($groupe);
        return $this->render('planning/seances-groupe.html.twig', [
            'groupe' => $groupe,
            'seances'=>$seancesGroupe,
        ]);
    }
    #[Route('/symfosail/seance/{seance}/participation/confirmer/{adherent}', name: 'seance_confirmer_participation')]
    public function confirmer(Seance $seance,Adherent $adherent,ParticipationRepository $participationRepository,EntityManagerInterface $entityManager): Response
    {
        $this->addFlash("success","Participation confirmée !");
        $participation = $participationRepository->findOneBy(["seance"=>$seance,"adherent"=>$adherent]);
        if(!$participation)
        {
            $participation = new Participation();
            $participation->setAdherent($adherent);
            $participation->setSeance($seance);
        }
        $participation->setStatut(StatutParticipation::present);
        $entityManager->persist($participation);
        $entityManager->flush();

        if($this->isGranted("ROLE_ADHERENT")){
            return $this->redirectToRoute("mon_planning");
        }
        return $this->redirectToRoute("seance",["id"=>$seance->getId()]);
    }
    #[Route('/symfosail/seance/{seance}/participation/annuler/{adherent}', name: 'seance_infirmer_participation')]
    public function infirmer(Seance $seance,Adherent $adherent,ParticipationRepository $participationRepository,EntityManagerInterface $entityManager): Response
    {
        $this->addFlash("success","Absence confirmée");
        $participation = $participationRepository->findOneBy(["seance"=>$seance,"adherent"=>$adherent]);
        if(!$participation)
        {
            $participation = new Participation();
            $participation->setAdherent($adherent);
            $participation->setSeance($seance);
        }
        $participation->setStatut(StatutParticipation::absent);
        $entityManager->persist($participation);
        $entityManager->flush();

        if($this->isGranted("ROLE_ADHERENT")){
            return $this->redirectToRoute("mon_planning");
        }
        return $this->redirectToRoute("seance",["id"=>$seance->getId()]);
    }
}
