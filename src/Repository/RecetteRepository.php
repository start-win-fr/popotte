<?php

namespace App\Repository;

use App\Entity\Recette;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * Le REPOSITORY sert à LIRE les recettes dans la base.
 *
 * Méthodes disponibles sans rien écrire :
 *   find(3)                                  → la recette n°3 (ou null)
 *   findAll()                                → toutes les recettes
 *   findBy(['categorie' => 'plat'])          → toutes les recettes d'une catégorie
 *   findOneBy(['titre' => 'Ratatouille'])    → une seule recette (ou null)
 *   count([])                                → le nombre de recettes
 *
 * @extends ServiceEntityRepository<Recette>
 */
class RecetteRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Recette::class);
    }

// Exemples générés par Symfony (en commentaire) :
// on écrira ici nos propres requêtes plus tard (avec le QueryBuilder).
//    /**
//     * @return Recette[] Returns an array of Recette objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('r')
//            ->andWhere('r.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('r.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Recette
//    {
//        return $this->createQueryBuilder('r')
//            ->andWhere('r.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
