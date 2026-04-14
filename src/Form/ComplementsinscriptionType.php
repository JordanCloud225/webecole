<?php

namespace App\Form;

use App\Entity\Etudiant;
use App\Entity\Modalitecptre;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;

class ComplementsinscriptionType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('anneescolaire', TextType::class,[
                'label' => 'Année scolaire',
                'required' => true,
            ])
        
            ->add('matetud', EntityType::class,[
                'class' => Etudiant::class,
                'choice_label' => 'matetud',
            ])
            ->add('libelle', EntityType::class,[
                'class' => Modalitecptre::class,
                'choice_label' => 'codemodalite',
            ])
            ->add('dateinscription', DateType::class,[
                'label' => 'Date',
                'widget' => 'single_text',
            ])
            ->add('nom', CheckboxType::class,[
                'readonly' => true,
                'required' => false,
            ])
            ->add('prenom', CheckboxType::class,[
                'readonly' => true,
                'required' => false,
            ])
            ->add('montant', MoneyType::class,[
                'label' => 'Montant versé',
                'currency' => 'null',
            ])
            ->add('pourcentage', TextType::class,[
                'label' => 'Enregistrement',
            ])
            ->add('montantremise', TextType::class,[
                'label' => 'Virement',
                'required' => false,
            ])
            ->add('reduction', TextType::class,[
                'label' => 'Autre',
                'required' => false,
            ])
            ->add('autoriserpar', TextType::class,[
                'label' => 'Montant Chèque',
                'currency' => 'null',
            ])
            ->add('typeformation', TextType::class,[
                'label' => 'Montant Espèce',
                'currency' => 'null',
            ])
            ->add('montant1', MoneyType::class,[
                'label' => 'Montant Virement',
                'currency' => 'null',
            ])
            ->add('solde', MoneyType::class,[
                'label' => 'Montant Autre',
                'currency' => 'null',
            ])
            ->add('etudext',CheckboxType::class,[
                'label'=> 'redouble',
                'required' => false,
            ])
            ->add('inscriptioncar',CheckboxType::class,[
                'label'=> 'redouble',
                'required' => false,
            ])
            ->add('professionel',CheckboxType::class,[
                'label'=> 'redouble',
                'required' => false,
            ])
            ->add('entreprise',CheckboxType::class,[
                'label'=> 'redouble',
                'required' => false,
            ])
            ->add('learning',CheckboxType::class,[
                'label'=> 'redouble',
                'required' => false,
            ])
            ->add('redouble',CheckboxType::class,[
                'label'=> 'redouble',
                'required' => false,
            ])
            ;
    }
}
