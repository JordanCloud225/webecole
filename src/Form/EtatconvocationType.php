<?php

namespace App\Form;

use App\Entity\Anneescolaire;
use App\Entity\Etudiant;
use App\Entity\Inscription;
use App\Entity\Modalite;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class EtatconvocationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options, ): void
    {
        $builder
            ->add('anneescolaire',EntityType::class,[
                'class' => Anneescolaire::class,
                'choice_label' => 'libelleannee',
                'placeholder' => '--choisir l\'année--',
                'required' => true,
            ])
            ->add('classe',ChoiceType::class,[
                'required' => true,
                'placeholder' => '--Choisissez la classe--',
                'choices' => [
                    'Choisissez d\'abord une année' => 0,
                ]
            ])
            ->add('examen',ChoiceType::class,[
                'placeholder' => '--Choisissez la session--',
                'required' => false,
                'multiple' => false,
                'expanded' => false,
                'choices' => [
                    'Session 1' =>  'Session 1',
                    'Session 2' => 'Session 2',
                ]
            ])
            ->add('faculte',ChoiceType::class,[
                'required' => false,
                'placeholder' => '--Choisissez la faculté--',
                'choices' => [
                    'SCIENCES ECONOMIQUES ET DE GESTION' => 'SCIENCES ECONOMIQUES ET DE GESTION',
                    'SCIENCES JURIDIQUES ET POLITIQUES' => 'SCIENCES JURIDIQUES ET POLITIQUES',
                    'SCIENCES ET TECHNOLOGIES' => 'SCIENCES ET TECHNOLOGIES',
                    'ARTS ET LETTRES' => 'ARTS ET LETTRES',
                    'SCIENCES HUMAINES ET SOCIALES' => 'SCIENCES HUMAINES ET SOCIALES',
                ]           
            ])
            ->add('departement',ChoiceType::class,[
                'required' => false,
                'placeholder' => '--Choisissez le département--',
                'choices' => [
                    'SCIENCES ECONOMIQUES' => 'SCIENCES ECONOMIQUES',
                    'ADMINISTRATION DES AFFAIRES' => 'ADMINISTRATION DES AFFAIRES',
                    'INSTITUT DE DEVELOPPEMENT' => 'INSTITUT DE DEVELOPPEMENT',
                    'SCIENCES DE L\'INFORMATION ET DE LA  COMMUNICATION' => 'SCIENCES DE L\'INFORMATION ET DE LA  COMMUNICATION',
                    'SCIENCES JURIDIQUES' => 'SCIENCES JURIDIQUES',
                    'SCIENCE POLITIQUE' => 'SCIENCE POLITIQUE',
                    'MATHEMATIQUES' => 'MATHEMATIQUES',
                    'SCIENCE DE L\'INGENIEUR' => 'SCIENCE DE L\'INGENIEUR',
                    'CINEMA ET PRODUCTION AUDIOVISUELLE' => 'CINEMA ET PRODUCTION AUDIOVISUELLE',
                    'MUSIQUE' => 'MUSIQUE',
                    'LETTRES ET LANGUES' => 'LETTRES ET LANGUES',
                    'GEOGRAPHIE' => 'GEOGRAPHIE' ,
                    'INFORMATIQUE' => 'INFORMATIQUE',
                ]            ])
            ->add('modalite',EntityType::class,[
                'required' => false,
                'class' => Modalite::class,
                'choice_label' => 'codemodalite',
                'placeholder' => '--choisir la modalité--',
            ])
            ->add('matetud',EntityType::class,[
                'required' => true,
                'class' => Etudiant::class,
                'choice_label' => 'matetud',
                'placeholder' => '--choisir le matricule--',
            ])
            ->add('identite',TextType::class,[
                'attr' => ['readonly' => true],
            ])
            ->add('validite',DateType::class)

            ->add('choix', ChoiceType::class, [
                'choices'  => [
                    'Montant' => 'montant',
                    'Pourcentage' => 'pourcentage',
                ],
                'expanded' => true,
                'multiple' => false,
                'required' => true,
            ])
            ->add('pourcentage',TextType::class,[
                'required' => false,
            ])
            ->add('montant',TextType::class,[
                'required' => false,
            ])
            
            
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'anneescolaire' => NULL,
            'classe' => NULL,
            'examen' => NULL,
            'faculte' => NULL,
            'departement' => NULL,
            'modalite' => NULL,
            'matetud' => NULL,
            'identite' => NULL,
            'validite' => NULL,
            'choix' => NULL,
            'pourcentage' => NULL,
            'montant' => NULL,
            'csrf_protection' => false,
        ]);
    }
}
