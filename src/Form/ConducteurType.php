<?php

namespace App\Form;

use App\Entity\Anneescolaire;
use App\Entity\Conducteur;
use Doctrine\ORM\EntityRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ConducteurType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
       
        $builder
            ->add('matconduit')
            ->add('nomconduct', TextType::class, [
                'required'=>true
            ])
            ->add('prenomconduct')
            ->add('telconduct', TextType::class, [
                'required'=>true
            ])
            ->add('marquevehic', TextType::class, [
                'required'=>true
            ])
            ->add('immatrivehi', TextType::class, [
                'required'=>true
            ])
            ->add('anneescolaire', EntityType::class, [
                'class' => Anneescolaire::class,
                'required' => true,
                'mapped' => true,
                'query_builder' => function (EntityRepository $er) {
                    return $er->createQueryBuilder('f')
                    ->where('f.deletedAt IS NULL')
                    ->orderBy('f.libelleannee', 'DESC');
                },
                'choice_label' => function ($anneescolaire) {
                    return $anneescolaires[$anneescolaire->getId()] = $anneescolaire->getLibelleannee();
                },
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
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Conducteur::class,
        ]);
    }
}
