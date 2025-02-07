<?php

namespace App\Form;

use App\Entity\Payment;
use App\Entity\TypeOfPayment;
use App\Repository\TypeOfPaymentRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class PaymentType extends AbstractType
{
  public function __construct(TypeOfPaymentRepository $typeOfPaymentRepository)
  {
    $this->typeOfPaymentRepository = $typeOfPaymentRepository;
  }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('value')
            ->add('TypeOfPayments', EntityType::class, [
                'class' => TypeOfPayment::class,
                'query_builder' => function (TypeOfPaymentRepository $repo) {
                    return $repo->createQueryBuilder('t')
                        ->where('t.title != :stripe')
                        ->setParameter('stripe', 'stripe');
                },
            ]);
        }
    

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Payment::class,
        ]);
    }
}
