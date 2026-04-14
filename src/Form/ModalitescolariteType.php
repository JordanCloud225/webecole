<?php

namespace App\Form;

use App\Entity\Anneescolaire;
use App\Entity\Filiere;
use App\Entity\Modalitescolarite;
use App\Entity\Niveau;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ModalitescolariteType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('versement1', TextType::class, [
                'required'=>true
            ])
            ->add('versement2')
            ->add('versement3')
            ->add('versement4')
            ->add('versement5')
            ->add('anneescolaire', EntityType::class, [
                'class' => Anneescolaire::class,
                'choice_label' => 'libelleannee',
                'required'=>true,
                'placeholder' => '--Choisissez une année--'

            ])
            ->add('filiere', EntityType::class, [
                'class' => Filiere::class,
                'choice_label' => 'libellefiliere',
                'required'=>true,
                'placeholder' => '--Choisissez une filière--'


            ])
            ->add('niveau', EntityType::class, [
                'class' => Niveau::class,
                'choice_label' => 'libelleniveau',
                'required'=>true,
                'placeholder' => '--Choisissez un niveau--'

            ])
            ->add('save', SubmitType::class, [
                'attr' => [
                    'value' => 'save'
                ]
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
            'data_class' => Modalitescolarite::class,
        ]);
    }
}
