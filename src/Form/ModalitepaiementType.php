<?php

namespace App\Form;

use App\Entity\Anneescolaire;
use App\Entity\Etablissement;
use App\Entity\Etudiant;
use App\Entity\Modalitepaiement;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ModalitepaiementType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('matetud', TextType::class, [
                'required'=>true
            ])
            ->add('codeclass', TextType::class, [
                'required'=>true
            ])
            ->add('codtranchmois')
            ->add('Ordremois')
            ->add('montantranch', TextType::class, [
                'required'=>true
            ])
    
            ->add('codetab', EntityType::class, [
                'class' => Etablissement::class,
                'choice_label' => 'codeetab ',
                'placeholder' => '--Selectionnez un etablissement--',
                'required'=>true

            ])
            ->add('anneescolaire', EntityType::class, [
                'class' => Anneescolaire::class,
                'choice_label' => 'libelleannee',
                'placeholder' => '--Selectionnez une année--',
                'required'=>true

            ])
            ->add('etudiants', EntityType::class, [
                'class' => Etudiant::class,
                'choice_label' => 'matetud',
                'placeholder' => '--Selectionnez un étudiant--',
                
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
            'data_class' => Modalitepaiement::class,
        ]);
    }
}
