<?php

namespace App\Form;

use App\Entity\User;
use App\Entity\Category;
use App\Entity\Activity;
use App\Entity\Tide;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use App\Repository\CategoryRepository;
use App\Repository\TideRepository;
use Symfony\Component\Form\AbstractType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Validator\Constraints\GreaterThanOrEqual;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Validator\Constraints\DateTime;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;

class ActivityType extends CalendarType
{

    private EntityManagerInterface $entityManager;
    private TideRepository $tideRepository;

    public function __construct(EntityManagerInterface $entityManager, TideRepository $tideRepository,)
    {
        $this->entityManager = $entityManager;
        $this->tideRepository = $tideRepository;
     
    }
    public function buildForm(FormBuilderInterface $builder,  array $options): void
    {
    
      
       
        parent::buildForm($builder,$options);
        $clickedDate = $options['clickedDate'] ?? null; // Récupération de la valeur passée
        $builder
       ->add('start', DateTimeType::class, [
            'date_widget' => 'single_text',
            'label' => 'Start',
            'data' => $clickedDate ? new \DateTime(($clickedDate)) : null, // Utiliser la valeur de 'clickedDate' pour pré-remplir le champ de date
        ])
        ->add('end', DateTimeType::class, [
            'date_widget' => 'single_text',
            'label' => 'End',
            'data' => $clickedDate ? new \DateTime(($clickedDate)) : null, // Utiliser la valeur de 'clickedDate' pour pré-remplir le champ de date
        ])  
       
     
        ->add('stock', IntegerType::class, [
            'constraints' => [
                new GreaterThanOrEqual([
                    'value' => 0,
                    'message' => 'Le stock ne peut pas être négatif.'
                ])
            ]
        ])
          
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
            
                        // Récupération de la valeur de la date
                $clickedDate = $options['clickedDate'] ?? null;
          // dd($clickedDate);
                // Affichage de la valeur de la date
                //dd($clickedDate);

                // Convertir la chaîne de caractères en un objet DateTime
                $clickedDateTime = \DateTime::createFromFormat('Y-m-d H:i', $clickedDate);
              // dd($clickedDateTime);

               $dateStr =  $clickedDateTime->format('Y-m-d');
             // dd($dateStr);
                // Trouver les marees de ce jour
                $tides = $this->tideRepository->findTide($dateStr);
           //   dd($tides);
             
              // Créer un tableau d'identifiants de marées
        $tideIds = [];
        foreach ($tides as $tide) {
            $tideIds[$tide->getId()] = $tide->getId();
        }
       //    dd($tideIds);
          // Ajouter les identifiants de marées comme champs cachés
    $builder->add('tideIds', HiddenType::class, [
        'data' => json_encode($tideIds), // Vous pouvez stocker les identifiants sous forme de chaîne JSON
        'mapped' => false, // Indique que cette option ne doit pas être mappée à une propriété de l'entité
    ]);
}            

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Activity::class,
           'clickedDate' => null, // Définir une valeur par défaut pour 'clickedDate'

        ]);
    }
}
