<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\OptionsResolver\OptionsResolver;
use App\Entity\Payment;
use App\Entity\TypeOfPayment;
use App\Repository\TypeOfPaymentRepository;

class PaymentType extends AbstractType
{
    private $typeOfPaymentRepository;

    public function __construct(TypeOfPaymentRepository $typeOfPaymentRepository)
    {
        $this->typeOfPaymentRepository = $typeOfPaymentRepository;
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('value', MoneyType::class, [
                'currency' => 'EUR',
                'scale' => 2, // Affiche 2 décimales
                // Enlève toute conversion : on veut afficher et enregistrer la valeur telle quelle
                'divisor' => 1,
                'data' => isset($options['restToPay']) ? (float)$options['restToPay'] : 0.00,
            ])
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
            'restToPay' => null, // Permet de passer la valeur de 'restToPay' lors de la création du formulaire
        ]);
        $resolver->setAllowedTypes('restToPay', ['null', 'float', 'int']);
    }
}

