<?php

namespace App\Form;

use App\Entity\Etablissement;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\UX\Dropzone\Form\DropzoneType;

class EtablissementType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('codeetab', TextType::class, [
                'required'=>true
            ])
            ->add('nometab', TextType::class, [
                'required'=>true
            ])
            ->add('logoetab', DropzoneType::class, [
                'required' => false, 
                'mapped' => false,
                'attr' => [
                    'placeholder' => 'Cliquer pour telecharger ou deplacer puis deposer votre image',
                ],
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
            'data_class' => Etablissement::class,
        ]);
    }
}
