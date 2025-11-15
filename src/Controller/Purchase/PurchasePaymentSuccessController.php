<?php

namespace App\Controller\Purchase;

use App\Entity\Purchase;
use App\Entity\Payment;
use App\Entity\TypeOfPayment;
use DateTimeImmutable;
use DateTimeZone;
use App\Stripe\StripeService;
use App\Service\CartService;
use App\Event\PurchaseSuccessEvent;
use App\Event\PurchaseSuccessEventStock;
use App\Repository\UserRepository;
use App\Repository\PurchaseItemRepository;
use App\Repository\PurchaseRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Routing\Annotation\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Contracts\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\HttpFoundation\Response;

class PurchasePaymentSuccessController extends AbstractController
{
    /**
     * @Route("/purchase/terminate/{id<[0-9]+>}", name="purchase_payment_success")
     * @IsGranted("ROLE_USER")
     */
    public function success(
        int $id,
        PurchaseRepository $purchaseRepository,
        EntityManagerInterface $em,
        CartService $cartService,
        StripeService $stripeService,
        EventDispatcherInterface $dispatcher,
        UserRepository $userRepository,
        PurchaseItemRepository $purchaseItemRepository
    ): Response {
        $purchase = $purchaseRepository->find($id);

        if (!$purchase || $purchase->getUser() !== $this->getUser() || $purchase->getStatus() === Purchase::STATUS_PAID) {
            return $this->redirectToRoute("app_purchase");
        }

        // Marquer la purchase comme payée
        $purchase->setStatus(Purchase::STATUS_PAID);
        $em->flush();

        // Vider le panier
        $cartService->empty();

        // Déclencher les événements
        $dispatcher->dispatch(new PurchaseSuccessEvent($purchase), 'purchase.success');
        $dispatcher->dispatch(new PurchaseSuccessEventStock($purchase), 'purchase.successStock');

        // Récupérer le montant à payer
        $purchaseItemIdArray = $purchaseRepository->findPurchaseItemIdArray($id);
        $paymentAmount = !empty($purchaseItemIdArray) ? $purchaseItemIdArray[0]['total'] : 0;

        // Récupérer l'utilisateur correspondant
        $purchaseItem = $purchase->getPurchaseItems()->first();
        $user = $purchase->getUser();

        // Créer le paiement
        $payment = new Payment();
        $payment->setValue($paymentAmount / 100);
        $payment->setCreated(new DateTimeImmutable('now', new DateTimeZone('Europe/Paris')));
        $typeOfPayment = $em->getRepository(TypeOfPayment::class)->findOneBy(['title' => 'stripe']);
        $payment->setTypeOfPayments($typeOfPayment);

        // Associer le paiement à la commande et au PurchaseItem
        $purchaseItem->addPayment($payment);
        $payment->addPurchaseItem($purchaseItem);
        $purchaseItem->setPurchase($purchase);

        // Persister les entités
        $em->persist($purchase);
        $em->persist($payment);
        $em->flush();

        $this->addFlash('success', "Votre commande a bien été enregistrée et payée, un mail va vous être envoyé");
        return $this->redirectToRoute("app_purchase");
    }

    /**
     * @Route("/purchase/terminatelien/{id<[0-9]+>}", name="purchase_payment_success_lien")
     * @IsGranted("ROLE_USER")
     */
    public function successLien(
        int $id,
        PurchaseRepository $purchaseRepository,
        EntityManagerInterface $em,
        CartService $cartService,
        StripeService $stripeService,
        EventDispatcherInterface $dispatcher,
        UserRepository $userRepository,
        PurchaseItemRepository $purchaseItemRepository
    ): Response {
        $purchase = $purchaseRepository->find($id);

        if (!$purchase || $purchase->getUser() !== $this->getUser() || $purchase->getStatus() === Purchase::STATUS_PAID) {
            return $this->redirectToRoute("app_purchase");
        }

        $user = $this->getUser();
        $userId = $user->getId();

        // Marquer toutes les commandes en attente comme payées
        $purchases = $purchaseRepository->findBy(['user' => $user, 'status' => Purchase::STATUS_PENDING]);
        foreach ($purchases as $userPurchase) {
            $userPurchase->setStatus(Purchase::STATUS_PAID);
        }
        $em->flush();

        // Vider le panier
        $cartService->empty();

        // Déclencher les événements
        $dispatcher->dispatch(new PurchaseSuccessEvent($purchase), 'purchase.success');
        $dispatcher->dispatch(new PurchaseSuccessEventStock($purchase), 'purchase.successStock');

        // Calculer le montant restant à payer
        $userPurchaseItems = $userRepository->getPurchaseUser($userId);
        $totalAllPurchase = 0;
        foreach ($userPurchaseItems as $p) {
            $totalAllPurchase += $p['quantity'] * $p['activityPrice'];
        }

        $totalPayments = $userRepository->getPaymentUser($userId);
        $sommeTotalPayment = array_sum(array_column(array_map(fn($p) => ['value' => $p['value'] * 100], $totalPayments), 'value'));
        $paymentAmount = $totalAllPurchase - $sommeTotalPayment;

        // Créer le paiement
        $purchaseItem = $purchase->getPurchaseItems()->first();
        $payment = new Payment();
        $payment->setValue($paymentAmount / 100);
        $payment->setCreated(new DateTimeImmutable('now', new DateTimeZone('Europe/Paris')));
        $typeOfPayment = $em->getRepository(TypeOfPayment::class)->findOneBy(['title' => 'stripe']);
        $payment->setTypeOfPayments($typeOfPayment);

        $purchaseItem->addPayment($payment);
        $payment->addPurchaseItem($purchaseItem);
        $purchaseItem->setPurchase($purchase);

        $em->persist($purchase);
        $em->persist($payment);
        $em->flush();

        $this->addFlash('success', "Votre commande a bien été enregistrée et payée, un mail va vous être envoyé");
        return $this->redirectToRoute("app_purchase");
    }
}
