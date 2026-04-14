<?php

namespace App\Form;

use App\Entity\Anneescolaire;
use App\Entity\Etudiant;
use App\Repository\EtudiantRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\RadioType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ProvenancetudType extends AbstractType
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
            ])
            ->add('villetudiant', EntityType::class, [
                'class' => Etudiant::class,
                'choice_label' => 'villebac',
                'placeholder' =>  '--Choix de la ville--',
                'query_builder' => function(EtudiantRepository $etud) use ($ids)
                {
                    return $etud->findbydeletedAt($ids);
                }
            ])
            ->add('ecoletudiant', EntityType::class, [
                'class' => Etudiant::class, 
                'choice_label' => 'ecoleprove',
                'placeholder' => '--Choix de l\école--',
                'query_builder' => function(EtudiantRepository $etud) use ($ids)
                {
                    return $etud->findbydeletedAt($ids);
                }
            ])
            ->add('choix', ChoiceType::class, [
                'choices'  => [
                    'Ecole' => 'ecole',
                    'Ville' => 'ville',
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
            'anneescolaire' => NULL,
            'etudiant' => NULL,
            'ville' => NULL,
            'ecole' => NULL,
            'ids' => NULL,

        ]);
    }
}
