<?php

namespace App\Form;

use App\Entity\Anneescolaire;
use App\Entity\Groupclass;
use App\Entity\Inscription;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ContactetudiantType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
        ->add('anneescolaires', EntityType::class, [
            'class' => Anneescolaire::class,
            'choice_label' => 'libelleannee',
            'placeholder'=> 'Choisir une année-scolaire',
            'label' => 'Année scolaires',
            'required' => true,
        ])

        ->add('codclass', EntityType::class, [
            'class' => Groupclass::class,
            'choice_label' => 'codegrclass',
            'placeholder'=> 'Choisir une classe',
            'label' => 'Classe',
            'required' => true,
        ])
        
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            // Configure your form options here
        ]);
    }
}
