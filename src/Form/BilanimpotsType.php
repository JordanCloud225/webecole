<?php

namespace App\Form;

use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class BilanimpotsType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('datdeb1', DateType::class, [
                'required' =>  false,
            ])
            ->add('datfin1', DateType::class, [
                'required' =>  false,
            ])
            ->add('datdeb2', DateType::class, [
                'required' =>  false,
            ])
            ->add('datfin2', DateType::class, [
                'required' =>  false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'datdeb1' => null,
            'datfin1' => null,
            'datdeb2' => null,
            'datfin2' => null
        ]);
    }
}
