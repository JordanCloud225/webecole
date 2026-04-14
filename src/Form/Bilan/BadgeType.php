<?php

namespace App\Form\Bilan;

use App\Entity\Anneescolaire;
use App\Entity\Etudiant;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class BadgeType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('anneescolaire',EntityType::class,[
                'class' => Anneescolaire::class,
                'multiple'=>false,
                'mapped'=>false,
                'choice_label' => 'libelleannee',
                'placeholder'=>' -- Sélectionner l\'année académique',

            ])
            ->add('matricule', EntityType::class,[
                'class' => Etudiant::class,
                'multiple'=>false,
                'mapped'=>false,
                'choices' => [],
                // 'placeholder'=>' -- Sélectionner l\'étudiant --',
                // 'autocomplete'=>true

            ])
            ->add('nom',TextType::class,[
                'required'=>false
            ])
            ->add('Lieunaissance',TextType::class,[
                'required'=>false
            ])

        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => NULL,
        ]);
    }
}