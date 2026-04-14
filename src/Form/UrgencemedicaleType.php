<?php

namespace App\Form;

use App\Entity\Anneescolaire;
use App\Entity\Etudiant;
use App\Entity\Filiere;
use App\Entity\Groupclass;
use App\Entity\Urgencemedicale;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class UrgencemedicaleType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('annescolaire',EntityType::class,[
                'class' => Anneescolaire::class,
                'choice_label' => 'libelleannee',
                'placeholder' => '--Choix de l\'année--',
                'mapped' => false,
                'required' => true,
            ])
            ->add('nometud',TextType::class,[
                'attr' => ['readonly' => true],
            ])
            ->add('prenetud',TextType::class,[
                'attr' => ['readonly' => true],
            ])
            ->add('matetud',EntityType::class,[
                'class' => Etudiant::class,
                'choice_label' => 'matetud',
                'placeholder' => '--Choix du matricule--',
                'mapped' => false,
                'required' => true,
            ])
            ->add('asthme')
            ->add('drepano')
            ->add('diabete')
            ->add('hta')
            ->add('pathologies')
            ->add('tailletud')
            ->add('poids')
            ->add('rhesuspositif')
            ->add('rhesusnegatif')
            ->add('groupesanguin')
            ->add('assure')
            ->add('nonassure')
            ->add('typeassurance')
            ->add('chu')
            ->add('clinique')
            ->add('preciser')
            ->add('observation')
            ->add('nomurgence')
            ->add('prenomurgence')
            ->add('contact')
            ->add('codclass',EntityType::class,[
                'class' => Groupclass::class,
                'choice_label' => 'codegrclass',
                'placeholder' => '--Choix de la classe--',
                'mapped' => false,
                'required' => true,
            ])
            ->add('filiere',EntityType::class,[
                'class' => Filiere::class,
                'choice_label' => 'libellefiliere',
                'placeholder' => '--Choix de la filière--',
                'mapped' => false,
                'required' => true,
            ])
            ->add('save',SubmitType::class,[
                'validate' => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Urgencemedicale::class,
            'annescolaire' => NULL,
            'matetud' => NULL,
            'codclass' => NULL,
            'filiere' => NULL
        ]);
    }
}
