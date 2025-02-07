<?php

namespace App\Form;

use App\Entity\PurchaseItem;
use App\Service\Formatdate;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;

class PurchaseItemType extends AbstractType
{
    private $formatdate;

    public function __construct(Formatdate $formatdate)
    {
        $this->formatdate = $formatdate;
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        // Get the titleCategory from options
        $titleCategory = $options['titleCategory'];
        $purchaseItemQuantity = $options['purchaseItemQuantity'];


        // Fetch activities based on titleCategory
        $activities = $options['activityRepository']->createQueryBuilder('a')
            ->join('a.category', 'c')
            ->where('c.titleCategory = :titleCategory')
            ->andWhere('a.stock >= :purchaseItemQuantity') 
            ->setParameter('purchaseItemQuantity', $purchaseItemQuantity) 
            ->setParameter('titleCategory', $titleCategory)
            ->orderBy('a.start', 'ASC')
            ->getQuery()
            ->getResult();

        // Group activities by month
        $groupedChoices = [];
        foreach ($activities as $activity) {
            $month = $activity->getStart()->format('F Y'); // Group by month and year
            $formattedDate = $this->formatdate->formatCustomDate($activity->getStart());
            $groupedChoices[$month][$formattedDate] = $activity->getId();
        }

        $builder
            ->add('activityPrice', MoneyType::class, [
                'label' =>'Activity Price',
                'required' => true,
                'currency' => 'EUR',
                'divisor' => 100,
            ])
            ->add('new_date', ChoiceType::class, [
                'choices' => $groupedChoices,
                'placeholder' => 'Choisir une nouvelle date',
                'required' => true,
                'mapped' => false,
            ])
            ->add('quantity', IntegerType::class, [
                'disabled' => true, // Rend le champ non modifiable
            ]);

        // Optionnel : si vous souhaitez également rendre le champ non modifiable visuellement
        $builder->addEventListener(FormEvents::PRE_SET_DATA, function (FormEvent $event) {
            $form = $event->getForm();
            $form->add('quantity', IntegerType::class, [
                'disabled' => true,
            ]);
        });
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => PurchaseItem::class,
            'titleCategory' => null,
            'activityRepository' => null,
            'purchaseItemQuantity' => null,

        ]);
       
    }
}