<?php

namespace App\Form;

use App\Entity\Anneescolaire;
use App\Entity\Groupclass;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class EtatsoldeclasseType extends AbstractType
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
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'anneescolaire' => NULL,
            'classe' => NULL,
        ]);
    }
}
