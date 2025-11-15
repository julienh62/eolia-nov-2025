<?php

namespace App\Controller;

use App\Entity\User;
use App\Repository\PaymentRepository;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;

class PaymentController extends AbstractController
{
    /**
     * @Route("/payment", name="app_payment")
     * @IsGranted("ROLE_USER", message="Vous devez être connecté pour accéder à vos commandes")
     */
    public function index(UserRepository $userRepository, PaymentRepository $paymentRepository): Response
    {
        // il faut verifier que le user est bien connecté grâce à la classe security
        /** @var User $user */
        $user = $this->getUser();

        if ($user === null) {
            throw $this->createAccessDeniedException('Utilisateur non connecté.');
        }

        // récupérer l'id
        $userId = $user->getId();
        $fullName = $user->getFullName();
        // dd($fullName);

        // Récupérer l'utilisateur depuis le repository pour accéder aux relations
        $user = $userRepository->find($userId);
        // dd($user);

        // Récupérer les achats de l'utilisateur
        $userPurchase = $userRepository->getPurchaseUser($userId);
        // dd($userPurchase);

        // Initialiser la variable pour stocker le total des achats
        $totalAllPurchase = 0;

        // Calculer la somme pour chaque instance
        foreach ($userPurchase as $purchase) {
            $totalAllPurchase += $purchase['quantity'] * $purchase['activityPrice'];
        }

        // Récupérer tous les paiements de l'utilisateur
        $totalPayments = $userRepository->getPaymentUser($userId);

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

        // Calculer le reste à payer
        $restToPay = $totalAllPurchase - $sommeTotalPayment;
        // dd($restToPay);

        if ($restToPay <= 0) {
            // Récupérer l'utilisateur
            $user = $userRepository->find($userId);

            // Récupérer toutes les commandes de l'utilisateur
            $purchases = $user->getPurchases();
            // ici tu peux faire quelque chose avec $purchases si besoin
        }

        return $this->render('payment/index.html.twig', [
            'user' => $user,
            'userPurchase' => $userPurchase,
            'paymentDetails' => $paymentDetails,
            'totalAllPurchase' => $totalAllPurchase,
            'sommeTotalPayment' => $sommeTotalPayment,
            'restToPay' => $restToPay
        ]);
    }
}
