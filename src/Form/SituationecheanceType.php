<?php

namespace App\Form;

use App\Entity\Anneescolaire;
use App\Entity\Groupclass;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class SituationecheanceType extends AbstractType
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
            ->add('classe',EntityType::class,[
                'class' => Groupclass::class,
                'choice_label' => 'codegrclass',
                'placeholder' => '--Choisissez une classe--',
            ])
            ->add('echeance', ChoiceType::class, [
                'choices' => [
                    'Janvier' => '01',
                    'Février' => '02',
                    'Mars' => '03',
                    'Avril' => '04',
                    'Mai' => '05',
                    'Juin' => '06',
                    'Juillet' => '07',
                    'Août' => '08',
                    'Septembre' => '09',
                    'Octobre' => '10',
                    'Novembre' => '11',
                    'Décembre' => '12',
                ],
                'placeholder' => 'Sélectionnez un mois', // Optionnel, ajoute une valeur par défaut
                'required' => true, // Indique si le champ est obligatoire
            ])
            ->add('datdelai',DateType::class)
        ;
    }
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            // Configure your form options here
        ]);
    }
}
