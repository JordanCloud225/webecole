<?php

namespace App\Form;

use App\Entity\Anneescolaire;
use App\Entity\Trajet;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ParlignecarType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('trajet', EntityType::class,[
                'class' => Trajet::class,
                'choice_label' => 'trajet',
                'placeholder' => '--Selectionnez une trajet--'
            ])
            ->add('anneescolaire',EntityType::class,[
                'class' => Anneescolaire::class,
                'choice_label' => 'libelleannee',
                'placeholder' => '--Choisir une année--',
                'required' => true,
            ])
            ->add('mois',ChoiceType::class,[
                'choices' => [
                    'Janvier' => '01',
                    'Fevrier' => '02',
                    'Mars' => '03',
                    'Avril' => '04',
                    'Mai' => '05',
                    'Juin' => '06',
                    'juillet' => '07',
                    'Août' => '08',
                    'Septembre' => '09',
                    'Octobre' => '10',
                    'Novembre' => '11',
                    'Décembre' => '12',
                ],
                'placeholder' => '--Sélectionnez un Mois--', // Pour une option vide par défaut
                'required' => true, // Rendre le champ obligatoire ou non
                'expanded' => false, // false pour un menu déroulant (combo box)
                'multiple' => false, // false pour une seule sélection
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
