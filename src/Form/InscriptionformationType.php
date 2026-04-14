<?php

namespace App\Form;

use App\Entity\Anneescolaire;
use App\Entity\Etudiant;
use App\Entity\Inscriptionformation;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class InscriptionformationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('anneescolaire',EntityType::class,[
               'class' => Anneescolaire::class,
               'choice_label' => 'libelleannee',
               'placeholder' => '--Slectionner une année--',
               'required' => true,
               'mapped' => false

            ])
            ->add('matetud',EntityType::class,[
                'class' => Etudiant::class,
                'choice_label' => 'matetud',
                'placeholder' => 'Matricule de l\'étudiant',
                'required' => true,
                'mapped' => false
            ])
            ->add('nometud',TextType::class,[
                'attr' => ['readonly' => true],
            ])
            ->add('prenometud',TextType::class,[
                'attr' => ['readonly' => true],
            ])
            ->add('lbinscrcptre')
            ->add('dateinscription', null, [
                'widget' => 'single_text',
            ])
            ->add('montant')
            ->add('solde')
            ->add('redouble',CheckboxType::class,[
                'label'=> 'redouble',
                'required' => false,
            ])
            ->add('neredouble',CheckboxType::class,[
                'label'=> 'ne redouble',
                'required' => false,
            ])
            ->add('inscription',CheckboxType::class,[
                'label'=> 'inscription',
                'required' => false,
            ])
            ->add('reinscription',CheckboxType::class,[
                'label'=> 'reinscription',
                'required' => false,
            ])
            ->add('mtreduct')
            ->add('pourcentage',null,[
                     'mapped' => false,           
                ])
            ->add('mtremise')
            ->add('totmt')
            ->add('type')
            ->add('save', SubmitType::class, [
                'attr' => [
                    'value' => 'save'
                ]
            ])           
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Inscriptionformation::class,
        ]);
    }
}
