<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\RecetteRepository;
use App\Entity\Recette;
use App\Form\RecetteType;
use Doctrine\ORM\EntityManagerInterface;

final class RecetteController extends AbstractController
{
    #[Route('/recettes', name: 'recette_index')]
    public function index(RecetteRepository $repository): Response
    {
        return $this->render('recette/index.html.twig', [
            'titre' => "Toutes les recettes",
            'recettes' => $repository->findAll()
        ]);
    }

    #[Route('/recettes/nouvelle', name: 'recette_new')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $recette = new Recette;
        $form = $this->createForm(RecetteType::class, $recette);
        $form->handleRequest($request);

        if ($form->isSubmitted()) {
            $em->persist($recette);
            $em->flush();

            return $this->redirectToRoute('recette_index');
        }

        return $this->render('recette/new.html.twig', [
            'form' => $form
        ]);
    }

    #[Route('/recettes/{id}', name: 'recette_show')]
    public function show(int $id, RecetteRepository $repository): Response
    {
        $recette = $repository->find($id);

        if ($recette === null) {
            throw $this->createNotFoundException("La recette $id n'existe pas");
        }

        return $this->render('recette/show.html.twig', [
            'recette' => $recette
        ]);
    }

    
}
