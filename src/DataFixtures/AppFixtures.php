<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\Recette;

/**
 * FIXTURES : des données de test pour remplir la base.
 *
 * Commande : php bin/console doctrine:fixtures:load
 * → vide la base, puis exécute la méthode load() ci-dessous.
 */
class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // Les 'id' de ce tableau ne sont pas utilisés : c'est la base qui attribue les id.
        $recettes = [
            ['id' => 1, 'titre' => 'Ratatouille', 'duree' => 90,
            'categorie' => 'plat', 'personnes' => 6],
            ['id' => 2, 'titre' => 'Omelette aux fines herbes', 'duree' => 10,
            'categorie' => 'plat', 'personnes' => 2],
            ['id' => 3, 'titre' => 'Tarte tatin', 'duree' => 75,
            'categorie' => 'dessert', 'personnes' => 8],
            ['id' => 4, 'titre' => 'Velouté de potimarron', 'duree' => 40,
            'categorie' => 'entree', 'personnes' => 4],
            ['id' => 5, 'titre' => 'Mousse au chocolat', 'duree' => 20,
            'categorie' => 'dessert', 'personnes' => 6],
            ['id' => 6, 'titre' => 'Salade de lentilles', 'duree' => 15,
            'categorie' => 'entree', 'personnes' => 4],
            ['id' => 7, 'titre' => 'Lasagnes', 'duree' => 90, 'categorie' => 'plat', 'personnes' => 4]
        ];

        // Pour chaque ligne du tableau : on crée un objet Recette et on le remplit avec les setters
        foreach($recettes as $recette) {
            $newRecette = new Recette();
            $newRecette->setTitre($recette['titre']);
            $newRecette->setDuree($recette['duree']);
            $newRecette->setCategorie($recette['categorie']);
            $newRecette->setPersonnes($recette['personnes']);
            // persist() : prépare l'enregistrement (rien n'est encore écrit en base)
            $manager->persist($newRecette);
        }


        // flush() : écrit tout en base en une seule fois, après la boucle
        $manager->flush();
    }
}
