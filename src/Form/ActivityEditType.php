<?php

namespace App\Form;

use App\Entity\User;
use App\Entity\Category;
use App\Repository\CategoryRepository;
use App\Entity\Activity;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Validator\Constraints\GreaterThanOrEqual;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;

class ActivityEditType extends CalendarType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
       
        parent::buildForm($builder,$options);
        $builder
       ->add('start', DateTimeType::class, [
            'date_widget' => 'single_text',
            'label' => 'Start',
        ])
        ->add('end', DateTimeType::class, [
            'date_widget' => 'single_text',
            'label' => 'End',
        ])  
        ->add('stock', IntegerType::class, [
            'constraints' => [
                new GreaterThanOrEqual([
                    'value' => 0,
                    'message' => 'Le stock ne peut pas être négatif.'
                ])
            ]
        ])
           /* ->add('price', MoneyType::class, [
                'label' => 'Prix de la seance',
                'constraints' => [
                    new NotBlank()
                ],
                'attr' => [
                   // 'class' =>'form-control',
                    'placeholder' =>'Prix de la séance'
                ],
                'divisor' => 100
            ])*/
            ->add('modifiedPrice', MoneyType::class, [
                'label' => 'nouveau prix?',
                'required' => false, // Rendre le champ facultatif
    
                'mapped' => true, // Indique que ce champ ne sera mappé à l'entité
                'attr' => [
                    // 'class' =>'form-control',
                     'placeholder' =>'nouveau prix?'
                 ],
                 'divisor' => 100
            ])
            ->add('category', EntityType::class, [
                'class' => Category::class,
                'query_builder' => function (CategoryRepository $er) { // CategoryRepository
                    return $er->createQueryBuilder('c')
                        ->andWhere('c.activity = :activity')
                        ->setParameter('activity', true);
                },
                'choice_label' => 'titleCategory',
                'label' => 'Catégorie',
            ]);
            
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Activity::class,

        ]);
    }
}
