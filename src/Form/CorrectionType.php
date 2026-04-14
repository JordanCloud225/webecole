<?php

namespace App\Form;

use App\Entity\Anneescolaire;
use App\Entity\Etudiant;
use App\Entity\Groupclass;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class CorrectionType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
        ->add('anneescolaireCor',EntityType::class,[
            'class' => Anneescolaire::class,
            'placeholder' => '--choix de l\'année--',
            'choice_label' => 'libelleannee',
            'required' => false,
        ])
        ->add('anneescolaireIncor',EntityType::class,[
            'class' => Anneescolaire::class,
            'placeholder' => '--choix de l\'année--',
            'choice_label' => 'libelleannee',
            'required' => false,
        ])
        ->add('matriculeCor',EntityType::class,[
            'class' => Etudiant::class,
            'choice_label' => 'matetud',
            'required' => false,
            'placeholder' => '--choix du Matricule--'
        ])
        ->add('matriculeIncor',EntityType::class,[
            'class' => Etudiant::class,
            'choice_label' => 'matetud',
            'required' => false,
            'placeholder' => '--choix du Matricule--'
        ])
        ->add('classeCor',EntityType::class,[
            'class' => Groupclass::class,
            'choice_label' => 'codegrclass',
            'required' => false,
            'placeholder' => '--choix de la classe--'
        ])
        ->add('classeIncor',EntityType::class,[
            'class' => Groupclass::class,
            'choice_label' => 'codegrclass',
            'required' => false,
            'placeholder' => '--choix de la classe--'
        ])
        ->add('filtre', ChoiceType::class, [
            'choices'  => [
                'Classe' => 'classe',
                'Classe Ind.' => 'classeind',
                'Matricule' => 'matricule',
                'Annee' => 'annee',
            ],
            'expanded' => true,
            'multiple' => false,
            'required' => true,
            'data' => 'annee'
        ])
        
        ->add('etat', SubmitType::class, [
            'validate' => false
        ])        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            // Configure your form options here
        ]);
    }
}
