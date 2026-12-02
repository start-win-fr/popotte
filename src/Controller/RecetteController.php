<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\RecetteRepository;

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
