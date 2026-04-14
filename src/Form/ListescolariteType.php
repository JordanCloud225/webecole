<?php

namespace App\Form;

use App\Entity\Anneescolaire;
use App\Entity\Modalitecptre;
use App\Repository\ModalitecptreRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ListescolariteType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
       $ids = $options['ids'];
        $builder
        ->add('anneescolaire', EntityType::class, [
            'class' => Anneescolaire::class,
            'choice_label' => 'libelleannee',
            'placeholder' => '--Choix de l\'année--',
            'required' => true,
            'attr' =>[
                'class' => 'form-control  col-sm-12 ',
            ]
        ])
        ->add('formation', EntityType::class, [
            'class' => Modalitecptre::class,
            'choice_label' => 'codemodalite',
            'placeholder' => '--choix de la formation-',
            'required' => true,
            'attr' =>[
                'class' => 'form-control  col-sm-12 ',
            ],
            'query_builder' => function(ModalitecptreRepository $mod) use ($ids)
                {
                    return $mod->findbydeletedAt($ids);
                }
        ])
        ->add('etat', SubmitType::class, [
          
        ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'formation' => NULL,
            'anneescolaire' => NULL,
            'ids' => NULL,
        ]);
    }
}
