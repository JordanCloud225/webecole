<?php  

namespace App\Form;  

use App\Entity\Anneescolaire;  
use App\Entity\Paiement;  
use Symfony\Bridge\Doctrine\Form\Type\EntityType;  
use Symfony\Component\Form\AbstractType;  
use Symfony\Component\Form\Extension\Core\Type\TextType;  
use Symfony\Component\Form\FormBuilderInterface;  
use Symfony\Component\OptionsResolver\OptionsResolver;  

class SuivipaieType extends AbstractType  
{  
    public function buildForm(FormBuilderInterface $builder, array $options): void  
    {  
        $builder  
            ->add('anneescolaire', EntityType::class, [  
                'class' => Anneescolaire::class,  
                'choice_label' => 'libelleannee', 
                'placeholder' => 'Choisir une année scolaire',
                'label' => 'Année scolaire',  
                'required' => true,
                'attr' => [  
                    'class' => 'form-control input',  
                    'id' => 'anneescolaire',  
                ],  
            ])  
            ->add('matetud', EntityType::class, [  
                'class' => Paiement::class,  
                'choice_label' => 'matetud',
                'placeholder' => 'Choisir un matricule',
                'label' => 'Matricule',  
                'required' => false,
                'attr' => [  
                    'class' => 'form-control input',  
                    'id' => 'matricule',  
                ],  
            ])  
            ->add('identite', TextType::class, [  
                'label' => 'Identité',  
                'required' => false,  
                'attr' => [  
                    'readonly' => true, // Non modifiable  
                    'class' => 'form-control input',  
                    'id' => 'identite',  
                ],  
            ])
            ;  
    }  

    public function configureOptions(OptionsResolver $resolver): void  
    {  
        $resolver->setDefaults([]);  
    }  
}