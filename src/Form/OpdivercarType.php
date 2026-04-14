<?php

namespace App\Form;

use App\Entity\Anneescolaire;
use App\Entity\Etudiant;
use App\Entity\Modalitesotra;
use App\Entity\Opdivercar;
use DateTime;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class OpdivercarType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('codannscol', EntityType::class, [
                'class' => Anneescolaire::class,
                'choice_label' => 'libelleannee',
                'placeholder' => '--Choissiez l\'année scolaire--',
                'mapped' => false,
                'required' => true,
            ])
            ->add('matetud', EntityType::class, [
                'class' => Etudiant::class,
                'choice_label' => 'matetud',
                'placeholder' => '--Choissiez le le matricule--',
                'mapped' => false,
                'required' => true,
            ])
            ->add('itineraire', EntityType::class, [
                'class' => Modalitesotra::class,
                'choice_label' => 'codemodalitesotra',
                'placeholder' => '--Choissiez l\'itinéraire--',
                'mapped' => false,
                'required' => true,

            ])
            ->add('mtmontant')
            ->add('montantverse')
            ->add('nom',TextType::class,[
                'attr' => ['readonly' => true],
            ])
            ->add('prenoms',TextType::class,[
                'attr' => ['readonly' => true],
            ])
            ->add('espece')
            ->add('cheque')
            ->add('virement')
            ->add('autres')
            ->add('numcheque')
            ->add('banque')
            ->add('nuvirement')
            ->add('mtlettre')

            ->add('numrecu', null)
            ->add('coderecu', null)
            ->add('dates', DateType::class, [
                'widget' => 'single_text',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Opdivercar::class,
        ]);
    }
}
