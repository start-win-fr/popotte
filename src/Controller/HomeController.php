<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Contrôleur de la page d'accueil.
 *
 * Un contrôleur, c'est une classe qui reçoit une requête (une URL visitée)
 * et renvoie une réponse (le plus souvent une page HTML).
 */
final class HomeController extends AbstractController
{
    // Quand on visite « / », Symfony appelle la méthode index() juste en dessous.
    // 'app_home' est le NOM de la route : on s'en sert pour faire des liens avec path('app_home').
    #[Route('/', name: 'app_home')]
    public function index(): Response
    {
        // render() fabrique la page HTML à partir du template Twig.
        // Le tableau contient les variables envoyées au template : "site_name" s'affiche avec {{ site_name }}.
        return $this->render('home/index.html.twig', [
            "site_name" => "Popotte - Livre de recette",
            "slogan" => "Des recettes simples pour tous les jours"
        ]);
    }
}
