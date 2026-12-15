<?php

namespace App\Controller;

// Les « use » importent les classes dont on a besoin dans ce fichier (comme un import en Python).
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\RecetteRepository;
use App\Entity\Recette;
use App\Form\RecetteType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * Tout ce qui concerne les recettes, c'est-à-dire le CRUD :
 *   - index()  : lister toutes les recettes   (Read)
 *   - new()    : créer une recette            (Create)
 *   - show()   : afficher une recette         (Read)
 *   - edit()   : modifier une recette         (Update)
 *   - delete() : supprimer une recette        (Delete)
 *
 * AbstractController nous donne des raccourcis : render(), redirectToRoute(), createForm()…
 */
final class RecetteController extends AbstractController
{
    // LISTE DES RECETTES : /recettes
    //
    // RecetteRepository $repository : on le demande en argument, Symfony nous le donne tout prêt.
    // Le repository sert à LIRE dans la base.
    #[Route('/recettes', name: 'recette_index')]
    public function index(RecetteRepository $repository): Response
    {
        return $this->render('recette/index.html.twig', [
            'titre' => "Toutes les recettes",
            // findAll() = SELECT * FROM recette → un tableau d'objets Recette
            'recettes' => $repository->findAll()
        ]);
    }

    // CRÉER UNE RECETTE : /recettes/nouvelle
    //
    // Cette méthode est appelée deux fois :
    //   1er passage (GET)  : on affiche le formulaire vide
    //   2e passage  (POST) : l'utilisateur a cliqué sur le bouton, on enregistre
    //
    // Attention : cette route doit rester AU-DESSUS de /recettes/{id},
    // sinon {id} attraperait le mot « nouvelle ».
    //
    // Request $request        : la requête HTTP, avec les données envoyées par le formulaire
    // EntityManagerInterface : l'outil qui ÉCRIT dans la base (le repository, lui, lit)
    #[Route('/recettes/nouvelle', name: 'recette_new')]
    #[IsGranted('ROLE_USER')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        // 1. Une recette vide, que le formulaire va remplir
        $recette = new Recette;
        // 2. On fabrique le formulaire (décrit dans src/Form/RecetteType.php), relié à cette recette
        $form = $this->createForm(RecetteType::class, $recette);
        // 3. Si le formulaire vient d'être envoyé, handleRequest() remplit $recette
        //    en appelant les setters : setTitre(), setDuree()…
        $form->handleRequest($request);

        // 4. Le formulaire a été envoyé ? On enregistre.
        //    (Bonne pratique : écrire « $form->isSubmitted() && $form->isValid() »
        //    pour vérifier aussi les règles de validation et le jeton de sécurité.)
        if ($form->isSubmitted()) {
            // persist() : « Doctrine, prends en charge cette NOUVELLE recette » (rien n'est encore écrit)
            $em->persist($recette);
            // flush() : maintenant, écris vraiment en base (requête INSERT)
            $em->flush();

            // On redirige après l'enregistrement : si l'utilisateur rafraîchit la page,
            // le formulaire n'est pas renvoyé une deuxième fois (pas de doublon).
            return $this->redirectToRoute('recette_index');
        }

        // Premier passage (ou formulaire pas encore envoyé) : on affiche la page avec le formulaire
        return $this->render('recette/new.html.twig', [
            'form' => $form
        ]);
    }

    // AFFICHER UNE RECETTE : /recettes/3, /recettes/7…
    //
    // {id} est la partie variable de l'URL.
    // Recette $recette : Symfony lit {id} dans l'URL, va chercher la recette en base
    // (comme un find($id)) et renvoie tout seul une erreur 404 si elle n'existe pas.
    #[Route('/recettes/{id}', name: 'recette_show')]
    public function show(Recette $recette): Response
    {
        return $this->render('recette/show.html.twig', [
            'recette' => $recette
        ]);
    }

    // MODIFIER UNE RECETTE : /recettes/3/modifier
    //
    // Presque comme new(), avec une seule vraie différence :
    // la recette vient de la base (au lieu d'un new Recette()), donc le formulaire s'affiche pré-rempli.
    #[Route('/recettes/{id}/modifier', name: "recette_edit")]
    public function edit(Recette $recette, Request $request, EntityManagerInterface $em): Response
    {
        // Le MÊME formulaire que pour la création, rempli avec les valeurs actuelles de la recette
        $form = $this->createForm(RecetteType::class, $recette);
        // Si le formulaire est envoyé : les nouvelles valeurs remplacent les anciennes dans $recette
        $form->handleRequest($request);

        if ($form->isSubmitted()) {
            // flush() suffit : Doctrine voit ce qui a changé et fait un UPDATE.
            $em->flush();

            return $this->redirectToRoute('recette_index');
        }

        return $this->render('recette/edit.html.twig', [
            'form' => $form,
            'recette' => $recette
        ]);
    }

    // SUPPRIMER UNE RECETTE : /recettes/3/supprimer
    //
    // ⚠️ Version provisoire : on supprime avec un simple lien (requête GET).
    // C'est dangereux : un robot, un aperçu de lien ou un autre site qui ouvre cette URL
    // supprime la recette. Étape suivante : formulaire POST + jeton CSRF.
    #[Route('/recettes/{id}/supprimer', name: "recette_delete")]
    public function delete(Recette $recette, EntityManagerInterface $em): Response
    {
        // remove() prépare la suppression, flush() exécute vraiment la requête DELETE
        $em->remove($recette);
        $em->flush();

        return $this->redirectToRoute('recette_index');
    }

    
}
