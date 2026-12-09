<?php

namespace App\Form;

use App\Entity\Recette;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;

/**
 * Le FORMULAIRE des recettes : il décrit la liste des champs.
 *
 * Pas de HTML ici : l'affichage se fait dans le template avec form_start(), form_widget(), form_end().
 * Ce même formulaire sert pour la création (new) ET la modification (edit).
 */
class RecetteType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            // add('nom du champ', type, options)
            //   - le nom doit être une propriété de l'entité Recette
            //   - null comme type : Symfony devine tout seul (string → champ texte)
            //   - label : le texte affiché au-dessus du champ
            //   - attr : des attributs HTML ajoutés au champ (ici un texte d'exemple grisé)
            ->add('titre', null, [
                'label' => "Nom de la recette",
                'attr' => ['placeholder' => "Ex. Lasagnes"]
            ])
            // int dans l'entité → Symfony affiche un champ nombre
            ->add('duree', null, [
                'label' => "Durée (en minutes)",
                'attr' => ['placeholder' => 1]
            ])
            // ChoiceType = une liste déroulante
            // Dans 'choices' : à gauche ce que voit l'utilisateur, à droite ce qui est enregistré en base
            ->add('categorie', ChoiceType::class, [
                'label' => 'Catégorie',
                'choices' => [
                    'Entrée' => 'entree',
                    'Plat' => 'plat',
                    'Dessert' => 'dessert'
                ]
            ])
            ->add('personnes', null, [
                'label' => "Nombre de personnes"
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        // data_class relie le formulaire à l'entité Recette :
        // le formulaire lit les getters pour se pré-remplir et appelle les setters quand on l'envoie.
        $resolver->setDefaults([
            'data_class' => Recette::class,
        ]);
    }
}
