<?php

namespace App\Form;

use App\Entity\Anneescolaire;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class EtatreductionsType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
        ->add('anneescolaire', EntityType::class, [
            'class' => Anneescolaire::class,
            'choice_label' => 'libelleannee',
            'label' => 'Année scolaires',
            'placeholder' => '--Choisissez une année scolaire--',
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
