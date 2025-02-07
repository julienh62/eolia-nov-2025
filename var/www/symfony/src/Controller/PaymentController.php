<?php

namespace App\Controller;

use App\Entity\User;
use App\Entity\Payment;
use App\Repository\PaymentRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;
use App\Repository\UserRepository;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;
use Symfony\Component\Security\Core\Security;
use Symfony\Component\Security\Core\User\UserInterface;
use Twig\Environment;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;

class PaymentController extends AbstractController
{
     /**
     * @Route("/payment", name="app_payment")
     * @IsGranted ("ROLE_USER", message ="Vous devez être connecté pour  accéder vos commandes" )
     */
    public function index(PaymentRepository $paymentRepository, UserRepository $userRepository)
    {
           //il faut verifier que le user est bien connecté
        //grace à la classe security
        /** @var User */
       $user = $this->getUser();

       // recuper l'id
       if ($user !== null) {
        // L'utilisateur est connecté
        $userId = $user->getId();

        $fullName = $user->getFullName();
       //dd($fullName);
      // Récupérer l'élément de commande correspondant à l'ID fourni
  $user = $userRepository->find($userId);
  //dd($user);
 
  $userPurchase = $userRepository->getPurchaseUser($userId);
   //dd($userPurchase);

 $totalAllPurchase = 0; // Initialiser la variable pour stocker le total des achats

    // Calculer la somme pour chaque instance
    foreach ($userPurchase as $purchase) {
        $totalAllPurchase += $purchase['quantity'] * $purchase['activityPrice'];
    }

 

 $totalPayments= $userRepository->getPaymentUser($userId);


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

//reste à payer
$restToPay = $totalAllPurchase - $sommeTotalPayment;
//dd($restToPay);
if ($restToPay <= 0)  {
    // Récupérer l'utilisateur
    $user = $userRepository->find($userId);
    // Récupérer toutes les commandes de l'utilisateur
    $purchases = $user->getPurchases();


}
       return $this->render('payment/index.html.twig', [
        'user' => $user,
        'userPurchase' => $userPurchase, 
        'paymentDetails' => $paymentDetails,
        'totalAllPurchase' => $totalAllPurchase, 
        'sommeTotalPayment' => $sommeTotalPayment,
        'restToPay' => $restToPay
    ]);

// ...
}

    }



}
