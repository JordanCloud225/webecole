<?php

namespace App\Form;

use App\Entity\Modalite;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ModaliteType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('codemodalite', TextType::class, [
                'required'=>true
            ])
            ->add('periodedebut', null, [
                'widget' => 'single_text',
                'required' => false,
                // this is actually the default format for single_text
                'format' => 'yyyy-MM-dd',
            ])
            ->add('periodefin', null, [
                'widget' => 'single_text',
                'required' => false,
                // this is actually the default format for single_text
                'format' => 'yyyy-MM-dd',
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
            'data_class' => Modalite::class,
        ]);
    }
}
