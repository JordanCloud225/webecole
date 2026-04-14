<?php

namespace App\Form;

use App\Entity\Anneescolaire;
use App\Entity\Filiere;
use App\Entity\Niveau;
use App\Entity\Scolarite;
use App\Repository\FiliereRepository;
use App\Repository\NiveauRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ScolariteType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $ids = $options['ids'];
        $builder 
            ->add('fraisinscription1',TextType::class,[
                'required' => true,
            ])
            ->add('fraisinscription2')
            ->add('scolarite1',TextType::class,[
                'required' => true,
            ])
            ->add('scolarite2',TextType::class,[
                'required' => true,
            ])
            ->add('scolarite3')
            ->add('scolarite4')
            ->add('scolarite5')
            ->add('scolarite6')
            ->add('scolarite7')
            ->add('scolarite8')
            ->add('fraisdivers') 
            ->add('scolarite')
            ->add('fraisinscription',TextType::class,[
                'required' => true,
            ])
            ->add('cycle',TextType::class,[
                'required' => true,
            ])
            ->add('codeniveau',EntityType::class,[
                'class'=>Niveau::class,
                'required' => true,
                'choice_label'=>'libelleniveau',
                'placeholder' => '--Selectionnez un niveau--',
                'query_builder' => function(NiveauRepository $niv) use ($ids)
                {
                    return $niv->findbydeletedAt($ids);
                }
            ])
          
            ->add('anneescolaire', EntityType::class, [
                'class' => Anneescolaire::class,
                'choice_label' => ' libelleannee',
                'required' => true,
                'placeholder' => '--Selectionnez l\'année--',

            ])
            ->add('filiere', EntityType::class, [
                'class' => Filiere::class,
                'choice_label' => 'libellefiliere',
                'required' => true,
                'placeholder' => '--Selectionnez la filière--',
                'query_builder' => function(FiliereRepository $fil) use ($ids)
                {
                    return $fil->findbydeletedAt($ids);
                }
            ])
            ->add('save', SubmitType::class, [
                'attr' => [
                    'value' => 'save'
                ]
            ]) 
            ->add('saveAndAdd', SubmitType::class, [
                'attr' => [
                    'value' => 'save-and-add'
                ]
            ] )
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Scolarite::class,
            'ids' => null,
        ]);
    }
}
