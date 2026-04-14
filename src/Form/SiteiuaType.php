<?php

namespace App\Form;

use App\Entity\Siteiua;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class SiteiuaType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('designation',TextType::class,[
                'required' => true,
            ])
            ->add('adresse',TextType::class,[
                'required' => true,
            ])
            ->add('telsite',TextType::class,[
                'required' => true,
            ])
            ->add('emailsite',EmailType::class,[
                'required' => true,
            ])
            ->add('nomdirecteur')
            ->add('teldirecteur')
            ->add('emaildirecteur')
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Siteiua::class,
        ]);
    }
}
