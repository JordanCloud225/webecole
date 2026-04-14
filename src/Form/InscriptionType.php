<?php

namespace App\Form;

use App\Entity\Anneescolaire;
use App\Entity\Etudiant;
use App\Entity\Filiere;
use App\Entity\Groupclass;
use App\Entity\Inscription;
use App\Entity\Niveau;
use App\Entity\Modalite;
use App\Repository\EtudiantRepository;
use App\Repository\FiliereRepository;
use App\Repository\GroupclassRepository;
use App\Repository\ModaliteRepository;
use App\Repository\NiveauRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class InscriptionType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $ids = $options['ids'];
       $codemodalite =  $options['codemodalite'];
        $builder
            ->add('codclass',null,[
                'attr'=>[
                    'readonly'=> true,
                ],
            ])
            ->add('nometud',TextType::class,[
                'required'=> true,
                'attr'=>[
                    'readonly'=> true,
                ],
            ])
            ->add('prenometud',TextType::class,[
                'required'=>true,
                'attr'=>[
                    'readonly'=> true,
                ],
            ])
            ->add('dateinscription', null, [
                'widget' => 'single_text',
            ])

            ->add('montant',TextType::class,[
                'required'=> true,
                'attr'=>[
                    'readonly'=> true,
                    'class' => 'text-info',
                ],
            ])
            ->add('solde',TextType::class,[
                'required'=> false,
                'attr'=>[
                    'readonly'=> true,
                    'class' => 'text-info',
                ],
            ])
            ->add('oriente')


            ->add('inscription')
            ->add('reinscription',null,['required'=>false])

            ->add('pourcentage',null,['required'=>false])
            ->add('mtremise',null,['required'=>false])
            ->add('mtreduction',null,['required'=>false])


            ->add('montantscolarite')
            ->add('montinscription')

            ->add('soldeant',null,['required'=>false])


            ->add('autoriserpar',null,['required'=>false])

            ->add('nonoriente',CheckboxType::class,[
                'label' => 'Privé(e)',
                'required'=> false,
                'attr'=>['class'=>'form-check-label']
            ])
            ->add('enattenteaffect',CheckboxType::class,['required'=>false])
            ->add('retardinscription',CheckboxType::class,[
                'mapped'=>false,
                'required'=>false,
            ])
            ->add('inscriptionprovisoire',null,['required'=>false])



            ->add('soutenance',null,['required'=>false])

            ->add('formationcontinuesoir',null,['required'=>false])
            ->add('formatcontligne',null,['required'=>false])
            ->add('etudiantmilitaire',null,['required'=>false])
            ->add('etudiantmilitaire1', CheckboxType::class, [
                'mapped'=>false,
                'required' => false,
            ])

            ->add('orienteing',null,['required'=>false])
            ->add('codegroupclass', EntityType::class,[
                'class'=>Groupclass::class,
                'choice_label'=>'codegrclass',
                'mapped'=>false,
                'choice_value'=>'codegrclass',
                'multiple' => false,
                'placeholder'=>'-- Sélectionner un groupe --',
                'query_builder' => function(GroupclassRepository $class) use ($ids)
                {
                    return $class->findbydeletedAt($ids);
                }
            ])
            ->add('anneescolaires', EntityType::class, [
                'class' => Anneescolaire::class,
                'choice_label' => 'libelleannee',
                'multiple' => false,
                'placeholder'=>'-- Sélectionner un annee scolaire --',
            ])
            ->add('etudiants', EntityType::class, [
                'class' => Etudiant::class,
                'choice_label'=>'matetud',
                'choice_value'=>'matetud',
                'autocomplete' => true,
                'multiple' => false,
                'placeholder'=>'-- Sélectionner un étudiant --',
                'query_builder' => function(EtudiantRepository $etud) use ($ids)
                {
                    return $etud->findbydeletedAt($ids);
                }
            ])
            ->add('filieres', EntityType::class, [
                'class' => Filiere::class,
                'choice_label' => 'libellefiliere',
                'choice_value' => 'libellefiliere',
                'placeholder'=>'-- Sélectionner une filière --',
                'query_builder' => function(FiliereRepository $fil) use ($ids)
                {
                    return $fil->findbydeletedAt($ids);
                }
            ])
            ->add('niveaus', EntityType::class, [
                'class' => Niveau::class,
                'choice_label' => 'libelleniveau',
                'choice_value'=>'libelleniveau',
                'placeholder'=>'-- Sélectionner le niveau --',
                'query_builder' => function(NiveauRepository $niv) use ($ids)
                {
                    return $niv->findbydeletedAt($ids);
                }
            ])
            ->add('modalites', EntityType::class, [
                'class' => Modalite::class,
                'mapped'=>false,
                'choice_label' => 'codemodalite',
                'choice_value' => 'codemodalite',
                'multiple' => false,
                'placeholder'=>'-- Sélectionner la modalité --',
                'attr'=>[
                    'readonly'=> true,
                    'class' => 'text-info',
                ],
                'query_builder' => function(ModaliteRepository $mod) use ($ids)
                {
                    return $mod->findbydeletedAt($ids);
                }
            ])
            ->add('modalitetext',HiddenType::class,[
                'required' => true,
                'mapped' => false,
                'data'=>$codemodalite,
                'attr'=>[
                        'readonly'=> true,
                        'class' => 'text-info',
                    ]
               ])
            ->add('codedepart',HiddenType::class,['required'=>false])
            ->add('statut',HiddenType::class)
            ->add('save',SubmitType::class)
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Inscription::class,
            'codemodalite' => '',
            'ids' => '',
        ]);
    }
}
