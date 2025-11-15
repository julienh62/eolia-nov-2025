<?php

namespace App\Controller\Admin;

use App\Entity\Payment;
use App\Entity\User;
use App\Service\Formatdate;
use App\Form\PaymentType;
use App\Entity\PurchaseItem;
use App\Entity\Purchase;
use App\Repository\UserRepository;
use App\Repository\PaymentRepository;
use App\Repository\PurchaseRepository;
use App\Repository\PurchaseItemRepository;
use App\Service\PaymentService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class AdminPaymentController extends AbstractController
{
    private PaymentService $paymentService;
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager, PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
        $this->entityManager = $entityManager;
    }

    #[Route('/admin/payment', name: 'app_admin_payment')]
    public function index(PaymentRepository $paymentRepository): Response
    {
        // Créer un objet DateTime représentant le début de la journée actuelle (00:00:00)
        $startOfDay = new \DateTimeImmutable('today');
        //dd($startOfDay);

        // Créer un objet DateTimeImmutable représentant la fin de la journée actuelle (23:59:59)
        // $endOfDay = $startOfDay->modify('tomorrow')->modify('-1 second');
        //dd($endOfDay);

        $dailyPaiement = $paymentRepository->getDailyPaiement($startOfDay);
        // dd($dailyPaiement);

        return $this->render('admin/admin_payment/index.html.twig', [
            'dailyPaiement' => $dailyPaiement
        ]);
    }

    #[Route('/admin/purchaseitem/{purchaseItemId}/{restToPay}/add_payment_solde', name: 'add_payment_solde')]
    public function addPaymentSolde(
        Request $request,
        PurchaseItemRepository $purchaseItemRepository,
        int $purchaseItemId,
        float $restToPay
    ): Response {
        // Récupérer l'élément de commande correspondant à l'ID fourni
        $purchaseItem = $purchaseItemRepository->find($purchaseItemId);

        // Créer une nouvelle instance de paiement
        $payment = new Payment();
        $payment->setValue($restToPay * 100); // Convertir en centimes

        // Créer le formulaire en passant l'entité avec la valeur préremplie
        $form = $this->createForm(PaymentType::class, $payment, [
            'restToPay' => $restToPay, // Utilisé pour pré-remplir "value"
        ]);

        // Traiter la soumission du formulaire
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Assigner l'élément de commande au paiement
            $payment->addPurchaseItem($purchaseItem);

            // Définir la date de création
            $payment->setCreated(new \DateTime());

            // Sauvegarder le paiement
            $this->entityManager->persist($payment);
            $this->entityManager->flush();

            // Récupérer l'ID de l'utilisateur pour la redirection
            $userId = $purchaseItem->getPurchase()->getUser()->getId();

            // Redirection vers la page de l'utilisateur
            return $this->redirectToRoute('admin_allPayments_show', ['userId' => (string)$userId]);
        }

        // Afficher le formulaire dans le template Twig avec restToPay
        return $this->render('admin/admin_payment/add_payment_solde.html.twig', [
            'form' => $form->createView(),
            'purchaseItem' => $purchaseItem,
            'restToPay' => $restToPay, // Passer restToPay à la vue
        ]);
    }

    #[Route('/admin/purchaseitem/{purchaseItemId}/add_payment', name: 'add_payment')]
    public function addPayment(
        Request $request,
        PurchaseItemRepository $purchaseItemRepository,
        int $purchaseItemId
    ): Response {
        // Récupérer l'élément de commande correspondant à l'ID fourni
        $purchaseItem = $purchaseItemRepository->find($purchaseItemId);
        //dd($purchaseItem);

        // Créer une nouvelle instance de paiement
        $payment = new Payment();

        // Créer le formulaire
        $form = $this->createForm(PaymentType::class, $payment);

        // Traiter la soumission du formulaire
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Assigner l'élément de commande au paiement
            $payment->addPurchaseItem($purchaseItem);

            // Set the created date to the current date and time
            $payment->setCreated(new \DateTime());

            // Sauvegarder le paiement
            $this->entityManager->persist($payment);
            $this->entityManager->flush();

            // Récupérer l'ID utilisateur
            $userId = $purchaseItem->getPurchase()->getUser()->getId();

            // Redirection vers la page de détails de l'utilisateur
            return $this->redirectToRoute('admin_allPayments_show', ['userId' => (string)$userId]);
        }

        // Afficher le formulaire dans le template Twig
        return $this->render('admin/admin_payment/add_payment.html.twig', [
            'form' => $form->createView(),
            'purchaseItem' => $purchaseItem,
        ]);
    }

    #[Route('/admin/payments/{purchaseItemId}', name: 'admin_payments_show')]
    public function showPayments(
        PurchaseItemRepository $purchaseItemRepository,
        int $purchaseItemId
    ): Response {
        // Récupérer l'élément de commande correspondant à l'ID fourni
        $purchaseItem = $purchaseItemRepository->find($purchaseItemId);
        //dd($purchaseItem);

        // Calculer la somme des paiements pour cet élément de commande
        $totalPayments = $this->paymentService->calculateTotalPayments($purchaseItemRepository, $purchaseItemId);
        // dd($totalPayments);

        $paymentDetails = $this->paymentService->getPaymentDetails($purchaseItemRepository, $purchaseItemId);
        //dd($paymentDetails);

        // Récupérer la commande associée à l'élément de commande
        $purchase = $purchaseItem->getPurchase();
        // dd($purchase);

        // Récupérer l'ID de l'utilisateur
        $userId = $purchase->getUser()->getId();
        //  dd($userId);

        // Calculer le solde restant à payer et mettre à jour le statut de la commande
        $remainingBalance = $this->paymentService->calculateRemainingBalance($purchase, $purchaseItem, $purchaseItemRepository, $purchaseItemId);
        //  dd($remainingBalance);

        /* Mettre à jour le statut de la commande si nécessaire
        if ($remainingBalance <= 0) {
            $purchase->setStatus(Purchase::STATUS_PAID);
            $entityManager->flush();
        } elseif ($remainingBalance >= 0) {
            $purchase->setStatus(Purchase::STATUS_PENDING);
            $entityManager->flush();
        } */

        $purchaseStatus = $purchaseItem->getPurchase()->getStatus();
        // dd($purchaseStatus);

        // dd('End of the controller');
        return $this->render('admin/admin_payment/show.html.twig', [
            'purchaseItem' => $purchaseItem,
            'totalPayments' => $totalPayments,
            'paymentDetails' => $paymentDetails,
            'remainingBalance' => $remainingBalance,
            'purchaseStatus' => $purchaseStatus,
            'userId' => $userId
        ]);
    }

    #[Route('/admin/allPayments/{userId}', name: 'admin_allPayments_show')]
    public function showAllPayments(
        UserRepository $userRepository,
        Formatdate $formatdateService,
        int $userId
    ): Response {
        // Récupérer l'élément de commande correspondant à l'ID fourni
        $user = $userRepository->find($userId);
        //dd($user);

        $email = $user->getEmail();
        // dd($email);

        $userId = $user->getId();
        // dd($userId);

        $userPurchase = $userRepository->getPurchaseUser($userId);
        //dd($userPurchase);

        // Tableau regroupé
        $groupedItems = [];

        foreach ($userPurchase as $item) {
            $activityId = $item['activityId'];

            if (!isset($groupedItems[$activityId])) {
                // Format the dates
                $formattedStartDate = $formatdateService->formatCustomDate($item['activityStart']);
                $formattedEndDate = $formatdateService->formatCustomDate($item['activityEnd']);

                $groupedItems[$activityId] = [
                    'activityId' => $activityId,
                    'activityStart' => $formattedStartDate,
                    'activityEnd' => $formattedEndDate,
                    'activityName' => $item['activityName'],
                    'activityPrice' => $item['activityPrice'],
                    'quantity' => 0,
                    'total' => 0,
                    'status' => $item['status'],
                    'purchaseId' => $item['purchaseId'],
                    'userId' => $item['userId'],
                    'purchaseItemId' => $item['purchaseItemId'],
                ];
            }

            $groupedItems[$activityId]['quantity'] += $item['quantity'];
            $groupedItems[$activityId]['total'] += $item['total'];

            // Vérification du statut
            if ($item['status'] === 'PENDING') {
                $groupedItems[$activityId]['status'] = 'PENDING';
            }
        }

        // Transformer le tableau associatif en un tableau indexé
        $groupedItems = array_values($groupedItems);
        // dd($groupedItems);

        $totalAllPurchase = 0; // Initialiser la variable pour stocker le total des achats

        // Calculer la somme pour chaque instance
        foreach ($userPurchase as $purchase) {
            $totalAllPurchase += $purchase['quantity'] * $purchase['activityPrice'];
        }
        //dd($totalAllPurchase);

        $totalPayments = $userRepository->getPaymentUser($userId);
        //dd($totalPayments);

        // Créer un tableau pour stocker les détails de chaque paiement
        $paymentDetails = [];

        // Extraire les valeurs de paiement et leurs dates de création
        foreach ($totalPayments as $payment) {
            $paymentDetails[] = [
                'value' => $payment['value'] * 100,
                'created' => $payment['created'],
                'title' => $payment['title'],
            ];
        }

        // Calculer la somme des paiements
        $sommeTotalPayment = array_sum(array_column($paymentDetails, 'value'));

        // reste à payer
        $restToPay = $totalAllPurchase - $sommeTotalPayment;
        //dd($restToPay);

        $statusUser = null; // Initialisation
        if ($restToPay <= 0) {
            $statusUser = 'PENDING';
        }

        return $this->render('admin/admin_payment/showAll.html.twig', [
            'user' => $user,
            'userPurchase' => $userPurchase,
            'paymentDetails' => $paymentDetails,
            'totalAllPurchase' => $totalAllPurchase,
            'sommeTotalPayment' => $sommeTotalPayment,
            'restToPay' => $restToPay,
            'groupedItems' => $groupedItems,
            'statusUser' => $statusUser,
        ]);
    }
}
