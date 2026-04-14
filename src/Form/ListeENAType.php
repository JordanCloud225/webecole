<?php

namespace App\Form;

use App\Entity\Anneescolaire;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ListeENAType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('anneescolaire', EntityType::class,[
                'class' => Anneescolaire::class,
                'choice_label' => 'libelleannee',
                'placeholder' => '--Choix de l\'année--',
                'required' => true,
            ])
            ->add('datdeb',DateType::class,[
                'widget' => 'single_text'
            ])
            ->add('datfin',DateType::class,[
                'widget' => 'single_text'
            ])
            ->add('etat',SubmitType::class)
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'anneescolaire' => NULL,
            'datdeb' => NULL,
            'datfin' => NULL,
        ]);
    }
}
