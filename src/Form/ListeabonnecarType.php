<?php

namespace App\Form;

use App\Entity\Anneescolaire;
use App\Entity\Modalite;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ListeabonnecarType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('anneescolaire', EntityType::class,[
                'class' => Anneescolaire::class,
                'choice_label' => 'libelleannee',
                'placeholder' => '--Choisissez une anneé--',
                'required' => true,
            ])
            ->add('modalite',EntityType::class,[
                'class' => Modalite::class,
                'choice_label' => 'codemodalite',
                'placeholder' => '--Choisissez une modalite--',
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
