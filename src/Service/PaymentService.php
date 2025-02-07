<?php

namespace App\Service;

use App\Repository\PurchaseItemRepository;
use App\Entity\Purchase;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\PurchaseItem;

class PaymentService
{
    private $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    public function calculateTotalPayments(PurchaseItemRepository $purchaseItemRepository, $id): float
    {
        // Récupérer les paiements associés à l'élément de commande
        $payments = $purchaseItemRepository->getPaymentPurchaseItem($id);
        //dd($payments);
        // Initialiser la somme des paiements à zéro
        $totalPayments = 0;
    
        // Parcourir les paiements et ajouter leur montant à la somme totale
       foreach ($payments as $payment) {
           $totalPayments += $payment['value'];
       }
    
        // Retourner la somme totale des paiements
        return $totalPayments;
    }
    
    public function getPaymentDetails(PurchaseItemRepository $purchaseItemRepository, $id): array
{
    // Récupérer les paiements associés à l'élément de commande
    $payments = $purchaseItemRepository->getPaymentPurchaseItem($id);
     //dd($payments);
    $paymentDetails = [];

    // Parcourir les paiements et récupérer les détails
    foreach ($payments as $payment) {
        $paymentDetails[] = [
            'value' => $payment['value'],
            'activityName' => $payment['activityName'], 
            'activityPrice' => $payment['activityPrice'],
            'start' => $payment['start'],
            'end' => $payment['end'],
            'quantity' => $payment['quantity'],
            'created' => $payment['created'],

          
        ];
      
    }

    // Retourner les détails des paiements
    return $paymentDetails;
}

public function calculateRemainingBalance(Purchase $purchase, PurchaseItem $purchaseItem, PurchaseItemRepository $purchaseItemRepository, $id): float
{
    // Récupérer l'élément de commande correspondant à l'ID fourni
    $purchaseItem = $purchaseItemRepository->find($id);

    // Calculer la somme totale des paiements pour cet élément de commande
    $totalPayments = $this->calculateTotalPayments($purchaseItemRepository, $id);
    //dd($totalPayments);
    // Récupérer le montant total de l'élément de commande
    $price = $purchaseItem->getActivityPrice($id);

    $totalPrice = $purchaseItem->getTotal($id);

    // Calculer le solde restant à payer
    $remainingBalance = ($totalPrice / 100 )- $totalPayments ;



     

    
    return $remainingBalance;
}

}
