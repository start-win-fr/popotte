<?php

namespace App\Form;

use App\Entity\Recette;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;

class RecetteType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('titre', null, [
                'label' => "Nom de la recette",
                'attr' => ['placeholder' => "Ex. Lasagnes"]
            ])
            ->add('duree', null, [
                'label' => "Durée (en minutes)",
                'attr' => ['placeholder' => 1]
            ])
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
        $resolver->setDefaults([
            'data_class' => Recette::class,
        ]);
    }
}
