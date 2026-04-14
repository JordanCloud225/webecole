<?php

namespace App\Form;

use App\Entity\Perso;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class PersoType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('codetab')
            ->add('matetud')
            ->add('datnaissetud', null, [
                'widget' => 'single_text',
            ])
            ->add('lnaissetud')
            ->add('nometud',TextType::class,[
                'required' => true,
            ])
            ->add('prenetud')
            ->add('genretud', ChoiceType::class,[
                'placeholder' => '',
                'choices'  => [
                    'Masculin' => 'm',
                    'Féminin' => 'f',
                ]])
            ->add('nationalite',TextType::class,[
                'required' => true,
            ])
            ->add('numactedenaiss',TextType::class,[
                'required' => true,
            ])
            ->add('statut')
            ->add('nompere')
            ->add('prenompere')
            ->add('professionpere')
            ->add('adressepere')
            ->add('domicilepere')
            ->add('teldomicilpere')
            ->add('telbureaupere')
            ->add('celpere')
            ->add('nommere')
            ->add('prenommere')
            ->add('adressemere')
            ->add('domicilemere')
            ->add('teldomicilemere')
            ->add('telbureaumere')
            ->add('celmere')
            ->add('nomcorrespondant')
            ->add('penomcorrespondant')
            ->add('adressecorrespondant')
            ->add('domicilecorrespondant')
            ->add('teldomicilecorresp')
            ->add('telbureaucorresp')
            ->add('celcorrespondant')
            ->add('matpc')
            ->add('bac',TextType::class,[
                'required' => true,
            ])
            ->add('annee')
            ->add('domicile',TextType::class,[
                'required' => true,
            ])
            ->add('adresseetud')
            ->add('lieutravailpere')
            ->add('lieutravailmere')
            ->add('lieutravailcorresp')
            ->add('telbur')
            ->add('telext')
            ->add('matnat')
            ->add('numtransfert')
            ->add('numsebo')
            ->add('ancienmat')
            ->add('inscrire')
            ->add('iddossier')
            ->add('piece1')
            ->add('piece2')
            ->add('piece3')
            ->add('piece4')
            ->add('piece5')
            ->add('datedepotdoss', null, [
                'widget' => 'single_text',
            ])
            ->add('anneeobtentionbac')
            ->add('contactetud')
            ->add('professionmere')
            ->add('professioncorresp')
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Perso::class,
        ]);
    }
}
