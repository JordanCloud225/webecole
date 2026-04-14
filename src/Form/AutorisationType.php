<?php

namespace App\Form;

use App\Entity\Etudiant;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class AutorisationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('matricule',EntityType::class,[
                'class' => Etudiant::class,
                'choice_label' => 'matetud',
                'placeholder' => '--Choisissez le matricule--'
            ])
            ->add('nom', TextType::class, [
                'required' => true,
                'attr' => [
                    'readonly' => true,
                ],
            ])
            ->add('prenom', TextType::class, [
                'required' => true,
                'attr' => [
                    'readonly' => true,
                ],
            ])
            ->add('solde', TextType::class, [
                'required' => true,
                'attr' => [
                    'readonly' => true,
                ],
            ])
            ->add('autorisation',CheckboxType::class,[
                'required' => false,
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
