<?php

namespace App\Controller;

use App\Entity\Intervention;
use App\Form\InterventionType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class InterventionController extends AbstractController
{
    #[Route('/intervention/new', name: 'intervention_new')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $intervention = new Intervention();

        $form = $this->createForm(InterventionType::class, $intervention);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($intervention);
            $em->flush();

            $this->addFlash('success', 'Intervention créée avec succès !');

            return $this->redirectToRoute('intervention_new');
        }

        return $this->render('intervention/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }
    #[Route('/intervention/list', name: 'intervention_list')]
public function list(Request $request, EntityManagerInterface $em): Response
{
    $repo = $em->getRepository(Intervention::class);

    // Récupérer les filtres depuis l'URL
    $technicien = $request->query->get('technicien');
    $etat = $request->query->get('etat');

    $criteria = [];
    if ($technicien) {
        $criteria['technicien'] = $technicien;
    }
    if ($etat) {
        $criteria['etat'] = $etat;
    }

    $interventions = $repo->findBy($criteria, ['date_intervention' => 'DESC']);

    return $this->render('intervention/list.html.twig', [
        'interventions' => $interventions,
        'technicien' => $technicien,
        'etat' => $etat,
    ]);
}
#[Route('/intervention/print/{id}', name: 'intervention_print')]
public function print(Intervention $intervention): Response
{
    return $this->render('intervention/print.html.twig', [
        'intervention' => $intervention
    ]);
}
#[Route('/intervention/update/{id}/{etat}', name: 'intervention_update')]
public function updateState(Intervention $intervention, string $etat, EntityManagerInterface $em): Response
{
    $intervention->setEtat($etat);
    $em->flush();

    $this->addFlash('success', "L'état de l'intervention a été mis à jour en '$etat'.");

    return $this->redirectToRoute('intervention_list');
}
}