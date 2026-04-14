<?php

namespace App\Form;

use App\Entity\Anneescolaire;
use App\Entity\Etudiant;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class SuivicarType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('anneescolaire',EntityType::class,[
                'class' => Anneescolaire::class,
                'choice_label' => 'libelleannee',
                'placeholder' => '--Choisissez une année--', 
            ])
            ->add('matetud', EntityType::class, [  
                'class' => Etudiant::class,  
                'choice_label' => 'matetud',
                'placeholder' => 'Choisir un matricule',
                'label' => 'Matricule',  
                'required' => true,
            ])  
            ->add('identite', TextType::class, [  
                'label' => 'Identité',  
                'required' => false,  
                'attr' => [  
                    'readonly' => true, // Non modifiable  
                ],  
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
                'placeholder' => '--Sélectionnez un Mois--', 
                'required' => true, 
                'expanded' => false, 
                'multiple' => false, 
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
