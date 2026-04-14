<?php

namespace App\Form;

use App\Entity\Anneescolaire;
use App\Entity\Filiere;
use App\Repository\FiliereRepository;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ListebadgeType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $ids = $options['ids'];
        $builder
        ->add('anneescolaire',EntityType::class,[
            'class' => Anneescolaire::class,
            'choice_label' =>  'libelleannee',
            'required' => true,
            'placeholder' => '--Choisissez l\'année scolaire--'
        ])
        ->add('filiere',EntityType::class,[
            'class' => Filiere::class,
            'choice_label' =>  'libellefiliere',
            'required' => true,
            'placeholder' => '--Choisissez la filière--',
            'query_builder' => function(FiliereRepository $fil) use ($ids)
            {
                return $fil->findbydeletedAt($ids);
            }
        ])
        ->add('datdeb', DateType::class,[
            'required' => true,
        ])
        ->add('datfin', DateType::class,[
            'required' => true,
        ])
        ->add('etat',SubmitType::class);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'anneescolaire' => NULL,
            'filiere' => NULL,
            'ids' => '',
        ]);
    }
}
