<?php

namespace App\Form;

use App\Entity\Anneescolaire;
use App\Entity\Trajet;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class JournalcarType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('anneescolaire',EntityType::class,[
                'class' => Anneescolaire::class,
                'choice_label' => 'libelleannee',
                'placeholder' => '--Choisissez une année--',
                'required' => true,
            ])
            ->add('ligne', EntityType::class,[
                'class' => Trajet::class,
                'choice_label' => 'trajet',
                'placeholder' => '--Choisissez un trajet--',
                'required' => true,
            ])
            ->add('mois',ChoiceType::class,[
                'choices' => [
                    'Janvier' => 'janvier',
                    'Fevrier' => 'fevrier',
                    'Mars' => 'mars',
                    'Avril' => 'avril',
                    'Mai' => 'mai',
                    'Juin' => 'juin',
                    'juillet' => 'juillet',
                    'Août' => 'août',
                    'Septembre' => 'septembre',
                    'Octobre' => 'octobre',
                    'Novembre' => 'novembre',
                    'Décembre' => 'décembre',
                ],
                'placeholder' => '--Sélectionnez un Mois--', 
                'required' => true, 
                'expanded' => false, 
                'multiple' => false, 
            ])
            ->add('datdeb', DateType::class,[
                'required' => true,
            ])
            ->add('datfin', DateType::class,[
                'required' => true,
            ]) 
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            // Configure your form options here
        ]);
    }
}
