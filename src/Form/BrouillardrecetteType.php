<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class BrouillardrecetteType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('datdeb1', DateType::class, [
                'required' => false,
            ])
            ->add('datfin1', DateType::class, [
                'required' => false,
            ])
            ->add('datdeb2', DateType::class, [
                'required' => false,
            ])
            ->add('datfin2', DateType::class, [
                'required' => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'datdeb1' => NULL,
            'datfin1' => NULL,
            'datdeb2' => NULL,
            'datfin2' => NULL

        ]);
    }
}
