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
}