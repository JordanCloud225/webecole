<?php

namespace App\Form;

use App\Entity\Anneescolaire;
use App\Entity\Groupclass;
use App\Entity\Niveau;
use App\Repository\GroupclassRepository;
use App\Repository\NiveauRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ListeclasserepriseType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $ids = $options['ids'];
        $builder
            ->add('anneescolaire', EntityType::class,[
                'class' => Anneescolaire::class,
                'choice_label' => 'libelleannee',
                'placeholder' => 'Choisir une année scolaire',
                'required' => true,
            ])
            ->add('classe', EntityType::class,[
                'class' => Groupclass::class,
                'choice_label' => 'codegrclass',
                'placeholder' => 'Choisir une classe',
                'required' => true,
                'query_builder' => function(GroupclassRepository $class) use ($ids)
                {
                    return $class->findbydeletedAt($ids);
                }
            ])
            ->add('niveau', EntityType::class,[
                'class' => Niveau::class,
                'choice_label' => 'libelleniveau',
                'placeholder' => 'Choisir un niveau',
                'required' => true,
                'query_builder' => function(NiveauRepository $niv) use ($ids)
                {
                    return $niv->findbydeletedAt($ids);
                }
            ])
            ->add('choix', ChoiceType::class, [
                'choices'  => [
                    'Année' => 'annee',
                    'Classe' => 'classe',
                    'Niveau' => 'niveau',
                ],
                'expanded' => true,
                'multiple' => false,
                'required' => true,
            ])
            ->add('etat', SubmitType::class, [
                'validate' => false
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'ids' => '',
        ]);
    }
}
