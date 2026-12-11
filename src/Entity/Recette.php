<?php

namespace App\Entity;

use App\Repository\RecetteRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * Une ENTITÉ : une classe PHP qui correspond à une table de la base de données.
 *
 *   classe Recette   <->  table recette
 *   une propriété    <->  une colonne
 *   un objet Recette <->  une ligne de la table
 *
 * Les lectures en base (find, findAll…) se font dans RecetteRepository.
 */
#[ORM\Entity(repositoryClass: RecetteRepository::class)]
class Recette
{
    // Clé primaire : la base donne la valeur toute seule (1, 2, 3…). On n'écrit jamais setId().
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    // #[ORM\Column] = une colonne en base. Ici VARCHAR(255) : texte de 255 caractères maximum.
    // ?string ... = null : la valeur est vide (null) tant qu'on ne l'a pas remplie.
    private ?string $titre = null;

    #[ORM\Column]
    // Nombre entier (INT) : la durée en minutes
    private ?int $duree = null;

    #[ORM\Column(length: 255)]
    // 'entree', 'plat' ou 'dessert' (voir la liste dans RecetteType)
    private ?string $categorie = null;

    #[ORM\Column]
    // Nombre de personnes
    private ?int $personnes = null;

    /**
     * @var Collection<int, Commentaire>
     */
    #[ORM\OneToMany(targetEntity: Commentaire::class, mappedBy: 'recette', orphanRemoval: true)]
    private Collection $commentaires;

    public function __construct()
    {
        $this->commentaires = new ArrayCollection();
    }

    // ---------------------------------------------------------------
    // GETTERS (lire une valeur) et SETTERS (modifier une valeur)
    //
    // Les propriétés sont privées : on passe obligatoirement par ces méthodes.
    // Dans Twig, {{ recette.titre }} appelle automatiquement getTitre().
    // Le formulaire, lui, appelle les setters : setTitre(), setDuree()…
    // ---------------------------------------------------------------
    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitre(): ?string
    {
        return $this->titre;
    }

    // Le setter renvoie l'objet lui-même (static) : on peut enchaîner les appels,
    // par exemple $recette->setTitre('Crêpes')->setDuree(30);
    public function setTitre(string $titre): static
    {
        $this->titre = $titre;

        return $this;
    }

    public function getDuree(): ?int
    {
        return $this->duree;
    }

    public function setDuree(int $duree): static
    {
        $this->duree = $duree;

        return $this;
    }

    public function getCategorie(): ?string
    {
        return $this->categorie;
    }

    public function setCategorie(string $categorie): static
    {
        $this->categorie = $categorie;

        return $this;
    }

    public function getPersonnes(): ?int
    {
        return $this->personnes;
    }

    public function setPersonnes(int $personnes): static
    {
        $this->personnes = $personnes;

        return $this;
    }

    /**
     * @return Collection<int, Commentaire>
     */
    public function getCommentaires(): Collection
    {
        return $this->commentaires;
    }

    public function addCommentaire(Commentaire $commentaire): static
    {
        if (!$this->commentaires->contains($commentaire)) {
            $this->commentaires->add($commentaire);
            $commentaire->setRecette($this);
        }

        return $this;
    }

    public function removeCommentaire(Commentaire $commentaire): static
    {
        if ($this->commentaires->removeElement($commentaire)) {
            // set the owning side to null (unless already changed)
            if ($commentaire->getRecette() === $this) {
                $commentaire->setRecette(null);
            }
        }

        return $this;
    }
}
