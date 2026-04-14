<?php

namespace App\Form;

use App\Entity\Opdivers;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class RecettediverstogeType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('datdeb', DateType::class,[
                'required' => true,
            ])
            ->add('datfin', DateType::class,[
                'required' => true,
            ])
            ->add('etat', SubmitType::class)
            ->add('libelle',EntityType::class,[
                'class' => Opdivers::class,
                'choice_label' => 'libelleop',
                'placeholder' => '--Choisir un libellé--',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'datdeb' => NULL,
            'datfin' => NULL
        ]);
    }
}
