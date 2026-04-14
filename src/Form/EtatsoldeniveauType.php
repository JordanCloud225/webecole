<?php

namespace App\Form;

use App\Entity\Anneescolaire;
use App\Entity\Niveau;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class EtatsoldeniveauType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('anneescolaire',EntityType::class,[
                'class' => Anneescolaire::class,
                'choice_label' => 'libelleannee',
                'placeholder' => '--Choix de l\'année--',
                'required' => true,
            ])
            ->add('niveau',EntityType::class,[
                'class' => Niveau::class,
                'choice_label' => 'libelleniveau',
                'placeholder' => '--Choix du niveau--',
                'required' => true,
            ])
            ->add('datdeb',DateType::class,[
                'required' => true,
            ])
            ->add('datfin',DateType::class,[
                'required' => true,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'anneescolaire' => NULL,
            'niveau' => NULL,
            'datdeb' => NULL,
            'datfin' => NULL,
        ]);
    }
}
