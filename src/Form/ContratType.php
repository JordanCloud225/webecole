<?php

namespace App\Form;

use App\Entity\Anneescolaire;
use App\Entity\Contrat;
use App\Entity\Designateur;
use App\Entity\Entreprise;
use App\Entity\Etudiant;
use App\Entity\Filiere;
use App\Entity\Niveau;
use App\Entity\Siteiua;
use App\Entity\Typecontrat;
use App\Repository\EtudiantRepository;
use App\Repository\FiliereRepository;
use App\Repository\NiveauRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ContratType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $ids = $options['ids'];
        $builder
            // ->add('typecontrat')
            // ->add('nomentreprise')
            ->add('datedebut', null, [
                'widget' => 'single_text',
            ])
            ->add('datefin', null, [
                'widget' => 'single_text',
            ])
            ->add('refcontrat')
            // ->add('libdepartement')
            // ->add('faculte')
            ->add('datecontrat', null, [
                'widget' => 'single_text',
            ])
            ->add('duree')
            // ->add('contratetud')
            // ->add('codecompte')
            // ->add('anneescolaire', EntityType::class, [
            //     'class' => Anneescolaire::class,
            //     'choice_label' => 'libelleannee',
            // ])
            ->add('typecontrats', EntityType::class, [
                'class' => Typecontrat::class,
                'choice_label' => 'typecontratlibelle',
                'required' => true,
                'placeholder' => '-- Choississez le type de contrat--'

            ])
          
            ->add('entreprises', EntityType::class, [
                'class' => Siteiua::class,
                'required' => true,
                'mapped' => false,
                'choice_label' => 'designation',
                'placeholder' => '-- Choississez l\'entreprise--'
            ])
       
            // ->add('designateurs', EntityType::class, [
            //     'class' => Designateur::class,
            //     'choice_label' => 'nomdesignateur',
            //     'multiple' => true,
            // ])
            ->add('nometud',null,[
                'mapped' => false,
                'attr'=>[
                    'readonly'=> true,
                ],
            ])
            ->add('prenometud',null,[
                'mapped' => false,
                'attr'=>[
                    'readonly'=> true,
                ],
            ])
            ->add('datenaissance',null,[
                'mapped' => false,
                'attr'=>[
                    'readonly'=> true,
                ],
            ])
            ->add('celetud',null,[
                'mapped' => false,
                'attr'=>[
                    'readonly'=> true,
                ],
            ])
            ->add('adressentre',null,[
                'mapped' => false,
                'attr'=>[
                    'readonly'=> true,
                ],
            ])
            ->add('nomrespoentre',null,[
                'mapped' => false,
                'attr'=>[
                    'readonly'=> true,
                ],
            ])
            ->add('telentre',null,[
                'mapped' => false,
                'attr'=>[
                    'readonly'=> true,
                ],
            ])
            ->add('celrespoentre',null,[
                'mapped' => false,
                'attr'=>[
                    'readonly'=> true,
                ],
            ])
            ->add('mailentre',null,[
                'mapped' => false,
                'attr'=>[
                    'readonly'=> true,
                ],
            ])
            ->add('photetud',null,[
                'mapped' => false,
                'attr'=>[
                    'readonly'=> true,
                ],
            ])
            ->add('etudiants', EntityType::class, [
                'class' => Etudiant::class,
                'choice_label'=>'matetud',
                'placeholder'=>'-- Sélectionner un étudiant --',
                'required' => true,
                'query_builder' => function(EtudiantRepository $etud) use ($ids)
                {
                    return $etud->findbydeletedAt($ids);
                }
            ])
            ->add('filiere', EntityType::class, [
                'class' => Filiere::class,
                'required' => true,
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
                'required' => true,
                'choice_label' => 'libelleniveau',
                'choice_value'=>'libelleniveau',
                'placeholder'=>'-- Sélectionner le niveau --',
                'query_builder' => function(NiveauRepository $niv) use ($ids)
                {
                    return $niv->findbydeletedAt($ids);
                }
            ])
            ->add('save', SubmitType::class, [
                
            ]) 
            ->add('saveAndAdd', SubmitType::class, [
                
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Contrat::class,
            'ids' => '',
        ]);
    }
}
