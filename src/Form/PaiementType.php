<?php

namespace App\Form;

use App\Entity\Anneescolaire;
use App\Entity\Banque;
use App\Entity\Etudiant;
use App\Entity\Paiement;
use App\Entity\Enreglement;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\RadioType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class PaiementType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {

        $builder
            ->add('anneescolaire',EntityType::class,[
                'class' => Anneescolaire::class,
                'multiple'=>false,
                'mapped'=>false,
                'choice_label' => 'libelleannee',
                'placeholder'=>' -- Sélectionner l\'année académique',

            ])
            ->add('matricule', EntityType::class,[
                'class' => Etudiant::class,
                'multiple'=>false,
                'mapped'=>false,
                'choice_label' => 'matetud',
                'choice_value' => 'matetud',
                'placeholder'=>' -- Sélectionner l\'étudiant',
                'autocomplete'=>true
            ])
            ->add('montant',TextType::class,[
                'mapped'=> false,
                'attr'=>['readonly' => true],
            ])
            ->add('solde',TextType::class,[
                'mapped'=> false,
                'attr'=>['readonly' => true],
            ])
            ->add('totalpaye',TextType::class,[
                'mapped'=> false,
                'attr'=>['readonly' => true],
            ])
            ->add('coderecu', HiddenType::class,[
                'attr'=>['readonly' => true],
            ])
            ->add(
                'modepaiement',
                ChoiceType::class,
                [
                    'attr'=>[
                        'class'=>'form-check-inline form-check-switch p-2 m-2',
                        'id' => "inlineRadio1",
                    ],
                    'choices' => [
                        '--  ESPECE --  ' => 'espece',
                        '--  CHEQUE --' => 'cheque',
                        '-- VIREMENT --' => 'virement',
                        '-- AUTRES --' => 'autres',
                        '-- PCHMES --' => 'pchmes',
                        '-- PCHMD --' => 'pchmd',
                        '-- PCHCP --' => 'pchcp',
                        '-- PCHORGINT' => 'pchorgint',
                    ],
                    'expanded'=>true,

                ]
            )

            ->add('montantverse')

            ->add('datepaiement', null, [
                'widget' => 'single_text',
            ])
            ->add('codclass',TextType::class,['attr'=>[
                'readonly'=>true,
            ]])
            ->add('identetud')

            ->add('enreglemt',EntityType::class,[
                'class'=>Enreglement::class,
                'mapped'=>false,
                'choice_label'=>'libelle',
                'choice_value'=>'libelle',
                'placeholder'=>'-- Mode de reglement --',
            ])
            ->add('numcheque')
            ->add('numcptevirement')
            ->add('banque',EntityType::class,[
                'class'=>Banque::class,
                'mapped'=>false,
                'choice_value'=>'libelle',
                'choice_label'=>'libelle',
            ])

//            ->add('reajust')


//            ->add('codeimpot')
            ->add('totalscolarite', TextType::class,['mapped'=>false,'attr'=>['readonly'=>true]])
            ->add('totalpayemt', TextType::class,['mapped'=>false,'attr'=>['readonly'=>true]])
            ->add('restepaye', TextType::class,['mapped'=>false,'attr'=>['readonly'=>true]])

            ->add('save',SubmitType::class)

        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Paiement::class,
        ]);
    }
}
