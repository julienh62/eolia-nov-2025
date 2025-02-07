<?php


namespace App\Controller\Purchase;

use Stripe\Stripe;
use App\Entity\Purchase;
use Stripe\PaymentIntent;
use App\Repository\PurchaseRepository;
use App\Repository\UserRepository;
use App\Repository\PurchaseItemRepository;
use Symfony\Component\Security\Core\Security;
use App\Stripe\StripeService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class PurchasePaymentController extends AbstractController{

    
    public function __construct(Security $security)
    {
        $this->security = $security;
    }
    /**
     *
     * @Route("/purchase/pay/{id<[0-9]+>}", name="purchase_payment_form")
     * IsGranted("ROLE_USER", message="Vous devez être connecté pour payer une commande")
     */   
    public function showCardForm($id, PurchaseRepository $purchaseRepository, UserRepository $userRepository,
    StripeService $stripeService){
      
        $purchase = $purchaseRepository->find($id);
       // dd($purchase);
        // dd($id);
         // je verifie purchase existe Ou que l'id de la purchase est bien le même 
        //que celui du user connecté ou encore la purchase a déja le statut Paid
        if(
            !$purchase ||
             ($purchase && $purchase->getUser() !== $this->getUser()) ||
             ($purchase && $purchase->getStatus() === Purchase::STATUS_PAID)
        ) {

            return $this->redirectToRoute('cart_index');
        }
                 

              //recuperer idpurchaseItem + total
              $purchaseItemArray = $purchaseRepository->findPurchaseItemIdArray($id);
             //  dd($purchaseItemIdArray);
      
             // Initialiser la somme à zéro
             $paymentAmount = 0;
      
              foreach ($purchaseItemArray as $item) {
                $paymentAmount += $item['total'];
                }
      
               // dd($paymentAmount);
             

                    // Get the payment intent with the calculated amount
                $intent = $stripeService->getPaymentIntent($paymentAmount, 'eur');
                //  dd($intent);
            
            return $this->render('purchase/payment.html.twig', [
                'clientSecret' => $intent->client_secret,
                'purchase' => $purchase,
                'paymentAmount' => $paymentAmount,
                'stripePublicKey' => $stripeService->getPublicKey()
            ]);



    }




 /**
     *
     * @Route("/purchase/paylien/{id<[0-9]+>}/{purchaseItemId<[0-9]+>}", name="purchase_payment_form_lien")
     * IsGranted("ROLE_USER", message="Vous devez être connecté pour payer une commande")
     */   
    public function showCardFormLien($id,$purchaseItemId,UserRepository $userRepository, PurchaseRepository $purchaseRepository, PurchaseItemRepository $purchaseItemRepository,
    StripeService $stripeService, EntityManagerInterface $em){
      

        $purchase = $purchaseRepository->find($id);
       //  dd($purchase);

         // dd($id);
          // Fetch the PurchaseItem entity
          $purchaseItem = $purchaseItemRepository->find($purchaseItemId);
        
          $user=$purchase->getUser();
         // dd($user);

           // Récupérer l'utilisateur connecté
        $user = $this->security->getUser();
       // dd($user);
        
         // je verifie purchase existe Ou que l'id de la purchase est bien le même 
        //que celui du user connecté ou encore la purchase a déja le statut Paid
        if(
            !$purchase ||
             ($purchase && $purchase->getUser() !== $this->getUser()) ||
             ($purchase && $purchase->getStatus() === Purchase::STATUS_PAID)
        ) {

            return $this->redirectToRoute('cart_index');
        }
       

 
      
        $userIdArray = $purchaseRepository->getUserIdArray($purchaseItemId);
        //dd($userIdArray, "userIdArray");
        $userId = $userIdArray['userIdArray']; // Supposons que 'userId' est le nom de la colonne contenant l'identifiant utilisateur
          //  dd($userId,"userId" );

        // Récupérer le user
        $user = $userRepository->find($userId);
        // dd($user, "user");

        $payments = $userRepository->getPaymentUser($userId);
       // dd($payments);

       $paymentsTotal = 0; 

       foreach ($payments as $payment) {
        $paymentsTotal += $payment['value'] * 100;
    }
       //dd($paymentsTotal);
      
                 
            // Retrieve all purchases linked to the logged-in user
            $purchases = $purchaseRepository->findBy(['user' => $user]);

            // Initialize an array to hold all purchase details
             $allPurchaseDetails = [];

            // Loop through each purchase and retrieve the details
            foreach ($purchases as $purchase) {
                // 
                $purchaseId = $purchase->getId();
                $purchaseDetails = $purchaseRepository->findPurchaseDetails($purchaseId);
               // dd($purchaseDetails);

                 // Add the details to the array
                $allPurchaseDetails[] = $purchaseDetails;
              
            }
     

           //    dd($allPurchaseDetails, "allPurchaseDetails");

                            // Initialize a variable to hold the sum of the totals
                $amountSomme = 0;

                // Loop through all purchase details to sum up the totals
                foreach ($allPurchaseDetails as $details) {
                    foreach ($details as $detail) {
                        $amountSomme += $detail['total'];
                    }
                }

                // Output the total payment amount for debugging
               // dd($amount, "amount");


               $paymentAmount = $amountSomme - $paymentsTotal ;
              // dd($paymentAmount, "paymentAmount");
         
             

                 // Get the payment intent with the calculated amount
                  $intent = $stripeService->getPaymentIntent($paymentAmount, 'eur');
                //  dd($intent);
            
  


        return $this->render('purchase/paymentlien.html.twig', [
            'clientSecret' => $intent->client_secret,
            'purchase' => $purchase,
            'stripePublicKey' => $stripeService->getPublicKey(),
            'purchaseId' => $id,
            'paymentAmount' =>  $paymentAmount,
            'amountSomme' => $amountSomme,
            'allPurchaseDetails' => $allPurchaseDetails,
            'paymentsTotal' => $paymentsTotal
            
        ]);

    }


    }
