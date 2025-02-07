<?php

namespace App\Form;

use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Bridge\Doctrine\Form\Type\EntityType; 
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Validator\Constraints\File;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Regex;


class ContactType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
      

        ->add('objetDuMessage', TextType::class, [
            'constraints' => [
                new NotBlank(['message' => 'Un objet est requis.']),
                new Length([
                    'max' => 50,
                    'maxMessage' => 'Le contenu ne doit pas dépasser {{ limit }} caractères.',
                ]),
            ],
            'attr' => [
                'class' => 'form-control',
            ],
            'label' => 'Objet',
        ])
        
        ->add('phone', TextType::class, [
            'constraints' => [
                new NotBlank(['message' => 'Le numéro de téléphone est requis.']),
                new Regex([
                    'pattern' => '/^\d{10,16}$/',
                    'message' => 'Veuillez entrer un numéro de téléphone valide .',
                ]),
            ],
            'label' => 'Numéro de téléphone',
        ])
        ->add('name', TextType::class, [
            'constraints' => [
                new NotBlank(['message' => 'Le nom est requis.']),
                new Length([
                    'max' => 50,
                    'maxMessage' => 'Le nom ne doit pas dépasser {{ limit }} caractères.',
                ]),
            ],
           
            'label' => 'name',
        ])
            ->add('email', EmailType::class, [
                'constraints' => [new NotBlank()],
                'attr' => [
                    'class' => 'form-control', // Ajoutez la classe Bootstrap form-control
                ],
            ])
            ->add('website', HiddenType::class, [
                'required' => false, // Ne pas rendre ce champ obligatoire
            ])
            ->add('message', TextareaType::class, [
                'constraints' => [
                    new NotBlank(),
                    new Length([
                        'max' => 50,
                        'maxMessage' => 'Le message ne doit pas dépasser {{ limit }} caractères.',
                    ]),
                ],
         
            ]) 
             ->add('envoyer', SubmitType::class, [
                'label' => 'Envoyer',
         
            ]);
    }
}
