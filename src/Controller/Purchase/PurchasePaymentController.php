<?php

namespace App\Controller\Purchase;

use Stripe\Stripe;
use App\Entity\Purchase;
use App\Repository\PurchaseRepository;
use App\Repository\UserRepository;
use App\Repository\PurchaseItemRepository;
use Symfony\Component\Security\Core\Security;
use App\Stripe\StripeService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Routing\Annotation\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class PurchasePaymentController extends AbstractController
{
    private Security $security;

    public function __construct(Security $security)
    {
        $this->security = $security;
    }

    /**
     * @Route("/purchase/pay/{id<[0-9]+>}", name="purchase_payment_form")
     * @IsGranted("ROLE_USER", message="Vous devez être connecté pour payer une commande")
     */
    public function showCardForm(
        int $id,
        PurchaseRepository $purchaseRepository,
        UserRepository $userRepository,
        StripeService $stripeService
    ): \Symfony\Component\HttpFoundation\Response {
        // Récupérer la purchase
        $purchase = $purchaseRepository->find($id);

        // Vérification sécurité : purchase existe, appartient à l'utilisateur connecté et n'est pas déjà payée
        if (
            !$purchase ||
            $purchase->getUser() !== $this->getUser() ||
            $purchase->getStatus() === Purchase::STATUS_PAID
        ) {
            return $this->redirectToRoute('cart_index');
        }

        // Récupérer tous les PurchaseItem liés
        $purchaseItemArray = $purchaseRepository->findPurchaseItemIdArray($id);

        // Calculer le montant total à payer
        $paymentAmount = 0;
        foreach ($purchaseItemArray as $item) {
            $paymentAmount += $item['total'];
        }

        // Créer l'intent Stripe avec le montant calculé
        $intent = $stripeService->getPaymentIntent($paymentAmount, 'eur');

        return $this->render('purchase/payment.html.twig', [
            'clientSecret' => $intent->client_secret,
            'purchase' => $purchase,
            'paymentAmount' => $paymentAmount,
            'stripePublicKey' => $stripeService->getPublicKey(),
        ]);
    }

    /**
     * @Route("/purchase/paylien/{id<[0-9]+>}/{purchaseItemId<[0-9]+>}", name="purchase_payment_form_lien")
     * @IsGranted("ROLE_USER", message="Vous devez être connecté pour payer une commande")
     */
    public function showCardFormLien(
        int $id,
        int $purchaseItemId,
        UserRepository $userRepository,
        PurchaseRepository $purchaseRepository,
        PurchaseItemRepository $purchaseItemRepository,
        StripeService $stripeService,
        EntityManagerInterface $em
    ): \Symfony\Component\HttpFoundation\Response {
        // Récupérer la purchase
        $purchase = $purchaseRepository->find($id);

        // Vérification sécurité
        if (
            !$purchase ||
            $purchase->getUser() !== $this->getUser() ||
            $purchase->getStatus() === Purchase::STATUS_PAID
        ) {
            return $this->redirectToRoute('cart_index');
        }

        // Récupérer le PurchaseItem et l'utilisateur
        $purchaseItem = $purchaseItemRepository->find($purchaseItemId);
        $userIdArray = $purchaseRepository->getUserIdArray($purchaseItemId);
        $userId = $userIdArray['userIdArray'];
        $user = $userRepository->find($userId);

        // Récupérer les paiements déjà effectués
        $payments = $userRepository->getPaymentUser($userId);
        $paymentsTotal = 0;
        foreach ($payments as $payment) {
            $paymentsTotal += $payment['value'] * 100;
        }

        // Récupérer tous les achats de l'utilisateur
        $purchases = $purchaseRepository->findBy(['user' => $user]);
        $allPurchaseDetails = [];
        foreach ($purchases as $p) {
            $purchaseDetails = $purchaseRepository->findPurchaseDetails($p->getId());
            $allPurchaseDetails[] = $purchaseDetails;
        }

        // Calculer le montant total de tous les achats
        $amountSomme = 0;
        foreach ($allPurchaseDetails as $details) {
            foreach ($details as $detail) {
                $amountSomme += $detail['total'];
            }
        }

        // Calculer le montant restant à payer
        $paymentAmount = $amountSomme - $paymentsTotal;

        // Créer l'intent Stripe
        $intent = $stripeService->getPaymentIntent($paymentAmount, 'eur');

        return $this->render('purchase/paymentlien.html.twig', [
            'clientSecret' => $intent->client_secret,
            'purchase' => $purchase,
            'stripePublicKey' => $stripeService->getPublicKey(),
            'purchaseId' => $id,
            'paymentAmount' => $paymentAmount,
            'amountSomme' => $amountSomme,
            'allPurchaseDetails' => $allPurchaseDetails,
            'paymentsTotal' => $paymentsTotal,
        ]);
    }
}
