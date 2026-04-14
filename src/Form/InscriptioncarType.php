<?php

namespace App\Form;

use App\Entity\Anneescolaire;
use App\Entity\Etudiant;
use App\Entity\Inscriptioncar;
use App\Entity\Inscriptionformation;
use App\Entity\Modalitesotra;
use App\Entity\Trajet;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class InscriptioncarType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('redouble')
            ->add('anneescolaire', EntityType::class, [
                'class' => Anneescolaire::class,
                'choice_label' => 'libelleannee',
                'placeholder' => '--Année académique--',
                'mapped' => false,
                'required' => true,
            ])
            ->add('matetud', EntityType::class, [
                'class' => Etudiant::class,
                'choice_label' => 'matetud',
                'placeholder' => '--Matricule de l\'étudiant--',
                'mapped' => false,
                'required' => true,

            ])
            ->add('nometud', TextType::class, [
                'required' => true,
                'attr' => [
                    'readonly' => true,
                ],
            ])
            ->add('prenometud', TextType::class, [
                'required' => true,
                'attr' => [
                    'readonly' => true,
                ],
            ])
            ->add('commune', EntityType::class, [
                'class' => Modalitesotra::class,
                'choice_label' => 'codemodalitesotra',
                'placeholder' => '--commune/quartier--',
                'mapped' => false

            ])
            ->add('ligne', EntityType::class, [
                'class' => Trajet::class,
                'choice_label' => 'libelle',
                'placeholder' => '--votre trajet--',
                'mapped' => false

            ])
            ->add('dateinscription', null, [
                'widget' => 'single_text',
            ])
            ->add('mtinscription')
            ->add('mtcar')

            ->add('neredouble', ChoiceType::class, [
                'choices' => [
                    'Prorata:1/2' => 0,
                    'Prorata:1/3' => 1,
                    'Prorata:2/3' => 2,
                    'Prorata:1/4' => 3,
                    'Prorata:3/4' => 4,
                ],
                'expanded' => true,
                'multiple' => false,
            ])
            ->add('montant')
            ->add('solde')
            ->add('mtreduct')
            ->add('save', SubmitType::class, [
                'validate' => false
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Inscriptioncar::class,
            'anneescolaire' => NULL,
            'matetud' => NULL,
            'commune' => NULL,
            'ligne' => NULL,
            'neredouble' =>  NULL,
        ]);
    }
}
