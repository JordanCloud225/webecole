<?php

namespace App\Form;

use App\Entity\Anneescolaire;
use App\Entity\Filiere;
use App\Entity\Niveau;
use App\Repository\FiliereRepository;
use App\Repository\NiveauRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ListecontactType extends AbstractType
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
            ->add('filiere', EntityType::class,[
                'class' => Filiere::class,
                'choice_label' => 'libellefiliere',
                'placeholder' => 'Choisir une filière',
                'required' => true,
               'query_builder' => function(FiliereRepository $fil) use ($ids)
                {
                    return $fil->findbydeletedAt($ids);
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
