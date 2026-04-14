<?php

namespace App\Form;

use App\Entity\Anneescolaire;
use App\Entity\Groupclass;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class EtatrelanceType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
        ->add('anneescolaire',EntityType::class,[
            'class' => Anneescolaire::class,
            'choice_label' => 'libelleannee',
            'placeholder' => '--Choisir une année--',
            'required' => true,
        ])
        ->add('classe',EntityType::class,[
            'class' => Groupclass::class,
            'choice_label' => 'codegrclass',
            'placeholder' => '--Choisir une classe--',
            'required' => true,
        ])
        ->add('datedelai', DateType::class, [
            'required' =>  false,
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
