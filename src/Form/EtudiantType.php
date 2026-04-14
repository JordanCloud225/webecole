<?php

namespace App\Form;

use App\Entity\Etablissement;
use App\Entity\Etudiant;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class EtudiantType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('matetud',TextType::class,[
                'attr'=>[
                    'required'=>true,
                ]
            ])
            ->add('nometud')
            ->add('prenometud')
            ->add('datenaiss', null, [
                'widget' => 'single_text',
            ])
            ->add('lieunaiss')
            ->add('genreetud',ChoiceType::class,[
                'choices'=>[
                    'MASCULIN' => 'M',
                    'FEMININ' => 'F',
                ]
            ])
//            ->add('anneeobtention')
//            ->add('statut')
            ->add('mompere',TextType::class,[
                'required'=>true,
            ])
            ->add('adressepere')
            ->add('celpere')
            ->add('nommere')
            ->add('celmere')
            ->add('professionpere',TextType::class,[
                'required'=>true,
            ])
            ->add('professionmere')
//            ->add('telbureaumere')
            ->add('lieumere')
            ->add('nomcorrespondant')
            ->add('celcorrespondant')
//            ->add('telbureaucorrespondant')
            ->add('professioncorrespondant')
            ->add('bac',TextType::class,[
                'required'=>true,
            ])
            ->add('contactetudiant')
            ->add('lieutravailpere')
            ->add('lieutravailcorrespondant')
            ->add('matnat')
            ->add('anneeobtbac')
            ->add('mumactenaiss')
            ->add('photoetud')
            ->add('numtable')
            ->add('mesrs')

            ->add('emailiua')
            ->add('nationalite',TextType::class,[
                'required'=>true,
            ])
            ->add('contactwhatetud')
            ->add('mailetud')
            ->add('villebac',TextType::class,[
                'required'=>true,
            ])
            ->add('ecoleprove',TextType::class,[
                'required'=>true,
            ])

            ->add('save', SubmitType::class, [
                'attr' => [
                    'value' => 'save'
                ]
            ]) 
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Etudiant::class,
        ]);
    }
}
