<?php

namespace App\Form;

use App\Entity\Anneescolaire;
use App\Entity\Groupclass;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class EtudiantinscritType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('anneescolaire', EntityType::class,[
                'class' => Anneescolaire::class,
                'choice_label' => 'libelleannee',
                'choice_value' => 'id',
                'placeholder' => '--Choississez une année',
                'required' => true,
            ])
            ->add('classe', EntityType::class,[
                'class' => Groupclass::class,
                'choice_label' => 'codegrclass',
                'placeholder' => 'Choisissez une classe',
                'required' => true,
            ])
            ->add('datdeb',DateType::class,[
                'required' => true,
            ])
            ->add('datfin',DateType::class,[
                'required' => true,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'datdeb' => NULL,
            'datfin' => NULL,
        ]);
    }
}
