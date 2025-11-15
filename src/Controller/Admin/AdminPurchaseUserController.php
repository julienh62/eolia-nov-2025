<?php

namespace App\Controller\Admin;

use App\Entity\User;
use App\Repository\PurchaseRepository;
use App\Repository\PurchaseItemRepository;
use App\Repository\PaymentRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;
use App\Service\Formatdate;
use Symfony\Component\HttpFoundation\Response;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;

class AdminPurchaseUserController extends AbstractController
{
    #[Route('admin/purchase/user/{user}', name: 'admin_user_purchase', methods: ['GET'])]
    public function index(
        User $user,
        Formatdate $formatdateService,
        PurchaseRepository $purchaseRepository,
        PurchaseItemRepository $purchaseItemRepository,
        PaymentRepository $paymentRepository
    ): Response {
        // Récupérer le nom complet, l'email et l'ID de l'utilisateur
        $fullName = $user->getFullName();
        $userId = $user->getId();
        $email = $user->getEmail();

        // Récupérer les achats et les items liés à cet utilisateur
        $listpurchaseItem = $purchaseRepository->findAllPurchaseUser($email);

        // Vérifier si l'utilisateur n'a pas encore de commandes
        if (empty($listpurchaseItem)) {
            $this->addFlash('info', 'Cet utilisateur n\'a pas encore effectué d\'achat.');
            return $this->redirectToRoute('admin_user_index');
        }

        // Récupérer les items non payés
        $unPayedPurchaseItemIdArray = $purchaseRepository->findPurchaseItemIdByStatus($email);
        $unPayedPurchaseItemId = !empty($unPayedPurchaseItemIdArray) ? $unPayedPurchaseItemIdArray[0]['purchaseItemId'] : null;

        // Récupérer les activityIds uniques
        $activityIds = array_unique(array_column($listpurchaseItem, 'activityId'));

        // Récupérer les détails des achats et paiements
        $results = $purchaseItemRepository->findDetailActivityIds($activityIds);
        $resultsPayment = $paymentRepository->getDetailPaymentByActivityUserIds($activityIds, $userId);

        // Calculer la somme des paiements par activityId
        $paymentsByActivityId = [];
        foreach ($resultsPayment as $payment) {
            if ($payment['userId'] === $userId) {
                $activityId = $payment['activityId'];
                $value = floatval($payment['value']);
                if (!isset($paymentsByActivityId[$activityId])) {
                    $paymentsByActivityId[$activityId] = 0;
                }
                $paymentsByActivityId[$activityId] += $value;
            }
        }

        // Calculer le total à payer par activityId
        $totalsToPayByActivityId = [];
        foreach ($results as $purchaseItem) {
            if ($purchaseItem['userId'] === $userId) {
                $activityId = $purchaseItem['activityId'];
                $total = $purchaseItem['total'] / 100; // Diviser par 100 pour obtenir la valeur en euros
                if (!isset($totalsToPayByActivityId[$activityId])) {
                    $totalsToPayByActivityId[$activityId] = 0;
                }
                $totalsToPayByActivityId[$activityId] += $total;
            }
        }

        // Calculer le reste à payer pour chaque activité
        $remainingToPay = [];
        foreach ($totalsToPayByActivityId as $activityId => $totalToPay) {
            $totalPayment = $paymentsByActivityId[$activityId] ?? 0;
            $remainingToPay[$activityId] = $totalToPay - $totalPayment;
        }

        // Regrouper les éléments par activité
        $groupedItems = [];
        foreach ($listpurchaseItem as $item) {
            $activityId = $item['activityId'];

            if (!isset($groupedItems[$activityId])) {
                $groupedItems[$activityId] = [
                    'activityId' => $activityId,
                    'start' => $formatdateService->formatCustomDate($item['start']),
                    'end' => $formatdateService->formatCustomDate($item['end']),
                    'title' => $item['title'],
                    'fullName' => $item['fullName'],
                    'activityPrice' => $item['activityPrice'],
                    'quantity' => 0,
                    'total' => 0,
                    'status' => $item['status'],
                    'purchaseId' => $item['purchaseId'],
                    'userId' => $item['userId'],
                    'purchaseItemId' => $item['purchaseItemId'],
                    'unPayedPurchaseItemId' => $unPayedPurchaseItemId,
                ];
            }

            $groupedItems[$activityId]['quantity'] += $item['quantity'];
            $groupedItems[$activityId]['total'] += $item['total'];

            if ($item['status'] === 'PENDING') {
                $groupedItems[$activityId]['status'] = 'PENDING';
            }
        }

        // Ajouter le reste à payer dans la structure finale
        $formattedGroupedItems = [];
        foreach ($groupedItems as $activityId => $activityData) {
            $remainingAmount = $remainingToPay[$activityId] ?? 0;
            $activityData['restToPay'] = $remainingAmount;
            $formattedGroupedItems[] = $activityData;
        }

        return $this->render('admin/admin_user/show/purchaseuseridall.html.twig', [
            'formattedGroupedItems' => $formattedGroupedItems,
            'totalActivities' => count($formattedGroupedItems),
            'fullName' => $fullName,
        ]);
    }

    #[Route('admin/purchase/user/{id}/{activityId}', name: 'admin_user_purchase_byActivity', methods: ['GET'])]
    public function purchaseActivity(User $user, int $id, Formatdate $formatdateService, PurchaseRepository $purchaseRepository): Response
    {
        $fullName = $user->getFullName();
        $email = $user->getEmail();
        $userId = $user->getId();

        $listpurchaseItem = $purchaseRepository->findAllPurchaseUser($email);
        $unPayedPurchaseItemIdArray = $purchaseRepository->findPurchaseItemIdByStatus($email);
        $unPayedPurchaseItemId = !empty($unPayedPurchaseItemIdArray) ? $unPayedPurchaseItemIdArray[0]['purchaseItemId'] : null;

        // Regrouper les éléments par activité
        $groupedItems = [];
        foreach ($listpurchaseItem as $item) {
            $activityId = $item['activityId'];
            if (!isset($groupedItems[$activityId])) {
                $groupedItems[$activityId] = [
                    'activityId' => $activityId,
                    'start' => $formatdateService->formatCustomDate($item['start']),
                    'end' => $formatdateService->formatCustomDate($item['end']),
                    'title' => $item['title'],
                    'fullName' => $item['fullName'],
                    'activityPrice' => $item['activityPrice'],
                    'quantity' => 0,
                    'total' => 0,
                    'status' => $item['status'],
                    'purchaseId' => $item['purchaseId'],
                    'userId' => $item['userId'],
                    'purchaseItemId' => $item['purchaseItemId'],
                    'unPayedPurchaseItemId' => $unPayedPurchaseItemId,
                ];
            }

            $groupedItems[$activityId]['quantity'] += $item['quantity'];
            $groupedItems[$activityId]['total'] += $item['total'];

            if ($item['status'] === 'PENDING') {
                $groupedItems[$activityId]['status'] = 'PENDING';
            }
        }

        $groupedItems = array_values($groupedItems);

        return $this->render('admin/admin_user/show_purchase.html.twig', [
            'fullname' => $fullName,
            'groupedItems' => $groupedItems,
        ]);
    }
}
