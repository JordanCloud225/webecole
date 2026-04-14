<?php

namespace App\Form;

use App\Entity\Anneescolaire;
use App\Entity\Tarifformation;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class TarifformationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('tarifeutidantuia', TextType::class, [
                'required'=>true
            ])
            ->add('tarifeutudiantext', TextType::class, [
                'required'=>true
            ])
            ->add('tarifprofessionnel', TextType::class, [
                'required'=>true
            ])
            ->add('tarifentreprise', TextType::class, [
                'required'=>true
            ])
            ->add('libelle', TextType::class, [
                'required'=>true
            ])
            ->add('save', SubmitType::class, [
                'attr' => [
                    'value' => 'save'
                ]
            ])  
            ->add('anneescolaire', EntityType::class, [
                'class' => Anneescolaire::class,
                'choice_label' => 'libelleannee',
            ])
            ->add('saveAndAdd', SubmitType::class, [
                'attr' => [
                    'value' => 'save-and-add'
                ]
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Tarifformation::class,
        ]);
    }
}
