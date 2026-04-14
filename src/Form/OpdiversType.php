<?php

namespace App\Form;

use App\Entity\Opdivers;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class OpdiversType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('prenom')
            ->add('nom')
            ->add('montantverse')
            ->add('codclass')
            ->add('numrecu')
            ->add('cheque')
            ->add('espece')
            ->add('numcheque')
            ->add('banque')
            ->add('virement')
            ->add('autre')
            ->add('mtcheque')
            ->add('mtespece')
            ->add('mtvirement')
            ->add('mtautre')
            ->add('numvirement')
            ->add('operateur')
            ->add('enresuppr')
            ->add('reajust')
            ->add('fraisinscriptionp')
            ->add('fraisannexe')
            ->add('fraiscolarite')
            ->add('operateursuppr')
            ->add('hs', null, [
                'widget' => 'single_text',
            ])
            ->add('datemodif', null, [
                'widget' => 'single_text',
            ])
            ->add('objetsuppr')
            ->add('verification')
            ->add('mtchequech')
            ->add('mtespecech')
            ->add('mtvirementch')
            ->add('mtautrech')
            ->add('numcomptecaisse')
            ->add('numcptecheq')
            ->add('numcptevire')
            ->add('numcpteautr')
            ->add('codeclasscolp')
            ->add('montantinscription')
            ->add('comptecltp')
            ->add('numcomptecaisses')
            ->add('montantcaisse')
            ->add('codeimpot')
            ->add('mtimpaye')
            ->add('opimpaye')
            ->add('mtlettre')
            ->add('mtimpot')
            ->add('mtimpayech')
            ->add('opimpye')
            ->add('dateimpaye', null, [
                'widget' => 'single_text',
            ])
            ->add('mtmontant')
            ->add('compteclient')
            ->add('comptecaisse')
            ->add('anneescolaire')
            ->add('libelleop')
            ->add('identetud')
            ->add('matetud')
            ->add('ordmois')
            ->add('codtranchmois')
            ->add('dates', null, [
                'widget' => 'single_text',
            ])
            ->add('createdAt', null, [
                'widget' => 'single_text',
            ])
            ->add('updatedAt', null, [
                'widget' => 'single_text',
            ])
            ->add('deletedAt', null, [
                'widget' => 'single_text',
            ])
            ->add('createdBy')
            ->add('updatedBy')
            ->add('deletedBy')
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
            'data_class' => Opdivers::class,
        ]);
    }
}
