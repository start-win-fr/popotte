<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\Recette;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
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

        foreach($recettes as $recette) {
            $newRecette = new Recette();
            $newRecette->setTitre($recette['titre']);
            $newRecette->setDuree($recette['duree']);
            $newRecette->setCategorie($recette['categorie']);
            $newRecette->setPersonnes($recette['personnes']);
            $manager->persist($newRecette);
        }


        $manager->flush();
    }
}
