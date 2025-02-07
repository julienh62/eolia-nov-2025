<?php

namespace App\Controller\Purchase;

use App\Entity\Purchase;
use App\Entity\Payment;
use App\Entity\TypeOfPayment;
use DateTimeImmutable;
use DateTimeZone;
use App\Stripe\StripeService;
use App\Entity\PurchaseItem;
use App\Service\CartService;
use Symfony\Component\HttpFoundation\Response;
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


class PurchasePaymentSuccessController extends AbstractController {
    /**
     *
     * @Route("/purchase/terminate/{id<[0-9]+>}", name="purchase_payment_success")
     * @IsGranted("ROLE_USER")
     */
    public function success($id, PurchaseRepository $purchaseRepository, EntityManagerInterface $em, 
     CartService $cartService, StripeService $stripeService, EventDispatcherInterface $dispatcher, 
     UserRepository $userRepository, PurchaseItemRepository $purchaseItemRepository){
        // je recupere la commande
        $purchase = $purchaseRepository->find($id);

        // je verifie purchase existe Ou que l'id de la purchase est bien le même 
        //que celui du user connecté ou encore la purchase a déja le statut Paid
        if(
            !$purchase ||
             ($purchase && $purchase->getUser() !== $this->getUser()) ||
             ($purchase && $purchase->getStatus() === Purchase::STATUS_PAID)
        ) {
            
             return $this->redirectToRoute("app_purchase");
        }


        // je fais passer statut paid
        $purchase->setStatus(Purchase::STATUS_PAID);
        $em->flush();

        //je vide le panier
        $cartService->empty();

        //Lancer un evnmnt qui permet aux autres develloper de reagir à la
        //prise d'une commande
        // purchase.success est le nom donné à l'evnmnt (dossier Event)
          $purchaseEvent = new PurchaseSuccessEvent($purchase);
          $dispatcher->dispatch($purchaseEvent, 'purchase.success');

        //Lancer un evnmnt qui permet de decrementer le stock de produit
        // purchase.successStock est le nom donné à l'evnmnt (dossier Event)
        $purchaseEventStock = new PurchaseSuccessEventStock($purchase);
        $dispatcher->dispatch($purchaseEventStock, 'purchase.successStock');

         //je recupere purchaseItemId et le total 
         $purchaseItemIdArray = $purchaseRepository->findPurchaseItemIdArray($id);
         //dd($purchaseItemIdArray);

          // Vérifiez si le tableau contient au moins un élément pour éviter des erreurs d'accès.
          if (!empty($purchaseItemIdArray) && isset($purchaseItemIdArray[0]['total'])) {
              $paymentAmount = $purchaseItemIdArray[0]['total'];
          } else {
              // Vous pouvez définir une valeur par défaut ou gérer l'erreur comme vous le souhaitez.
              $paymentAmount = 0; // ou une autre valeur par défaut appropriée
          }

         // dd($paymentAmount);
        // Réindexer le tableau pour s'assurer que l'élément recherché est à l'index 0
        $reindexedArray = array_values($purchaseItemIdArray);
        if (!empty($reindexedArray)) {
            // Accéder à l'élément à l'index 0 du tableau réindexé
            $purchaseItemId = $reindexedArray[0]["purchaseItemIdArray"];
            // Faites quelque chose avec $purchaseItemId
        } else {
            $purchaseItemId = null; // ou une autre valeur par défaut appropriée à votre application
            // ou vous pouvez afficher un message d'erreur
            echo "Le tableau est vide ou l'élément recherché n'existe pas.";
        }
        $userIdArray = $purchaseRepository->getUserIdArray($purchaseItemId);
        //dd($userIdArray);
        $userId = $userIdArray['userIdArray'];
     // dd($userId);

    
             // Récupérer l'élément de commande correspondant à l'ID fourni
         $user = $userRepository->find($userId);
         // dd($user);
   
    
        $em = $this->getDoctrine()->getManager();
            // Create and save payment entity
        $payment = new Payment();
        $payment->setValue($paymentAmount / 100);
        // Créer un objet DateTimeImmutable avec le fuseau horaire de Paris
        $currentTime = new DateTimeImmutable('now', new DateTimeZone('Europe/Paris'));
        $payment->setCreated($currentTime);
        //dd($payment); 

        // Récupérer l'entité TypeOfPayment correspondant à 'stripe'
        $typeOfPayment = $em->getRepository(TypeOfPayment::class)->findOneBy(['title' => 'stripe']);
        //dd($typeOfPayment);
        $payment->setTypeOfPayments($typeOfPayment);
        // Récupérer l'achat de la commande (supposons que cela soit accessible directement)
        // Récupérer l'achat de la commande à partir du repository
        $purchase = $purchaseRepository->find($id);


        $purchaseItem = $purchase->getPurchaseItems()->first();
        // dd($purchaseItem);
        // Associer l'instance de paiement à l'achat de la commande
        $purchaseItem->addPayment($payment);
        //dd($purchaseItem);
        // Associer l'achat de la commande à l'instance de paiement
        $payment->addPurchaseItem($purchaseItem);

        
        // Associate the purchaseItem with the overall purchase
        $purchaseItem->setPurchase($purchase);

        

        // Persist and flush entities
        $em->persist($purchase);
        $em->persist($payment);
        $em->flush();
    
        //dd($purchase, $payment);
       
        //jr redirige 
          $this->addFlash('success', "Votre commande a bien été enregistrée et payée, un mail va vous être envoyé");
         return $this->redirectToRoute("app_purchase");


    }



 /**
     *
     * @Route("/purchase/terminatelien/{id<[0-9]+>}", name="purchase_payment_success_lien")
     * @IsGranted("ROLE_USER")
     */
    public function successLien($id, PurchaseRepository $purchaseRepository, EntityManagerInterface $em, 
     CartService $cartService, StripeService $stripeService, EventDispatcherInterface $dispatcher, 
     UserRepository $userRepository, PurchaseItemRepository $purchaseItemRepository){
        // je recupere la commande
        $purchase = $purchaseRepository->find($id);

        // je verifie purchase existe Ou que l'id de la purchase est bien le même 
        //que celui du user connecté ou encore la purchase a déja le statut Paid
        if(
            !$purchase ||
             ($purchase && $purchase->getUser() !== $this->getUser()) ||
             ($purchase && $purchase->getStatus() === Purchase::STATUS_PAID)
        ) {
            
             return $this->redirectToRoute("app_purchase");
        }

         // Get the user ID
         $user = $this->getUser();
         $userId = $user->getId();
 
         // Find all purchases for the current user that are not yet paid
         $purchases = $purchaseRepository->findBy(['user' => $user, 'status' => Purchase::STATUS_PENDING]);
 
         foreach ($purchases as $userPurchase) {
             // Set the status to paid
             $userPurchase->setStatus(Purchase::STATUS_PAID);
         }
 
         // Flush changes to the database
         $em->flush();
        
         // Empty the cart
        $cartService->empty();

        //Lancer un evnmnt qui permet aux autres develloper de reagir à la
        //prise d'une commande
        // purchase.success est le nom donné à l'evnmnt (dossier Event)
          $purchaseEvent = new PurchaseSuccessEvent($purchase);
          $dispatcher->dispatch($purchaseEvent, 'purchase.success');

        //Lancer un evnmnt qui permet de decrementer le stock de produit
        // purchase.successStock est le nom donné à l'evnmnt (dossier Event)
        $purchaseEventStock = new PurchaseSuccessEventStock($purchase);
        $dispatcher->dispatch($purchaseEventStock, 'purchase.successStock');


        $purchaseItemIdArray = $purchaseRepository->findPurchaseItemIdArray($id);
     // dd($purchaseItemIdArray);
        // Réindexer le tableau pour s'assurer que l'élément recherché est à l'index 0
        $reindexedArray = array_values($purchaseItemIdArray);
        if (!empty($reindexedArray)) {
            // Accéder à l'élément à l'index 0 du tableau réindexé
            $purchaseItemId = $reindexedArray[0]["purchaseItemIdArray"];
            // Faites quelque chose avec $purchaseItemId
        } else {
            $purchaseItemId = null; // ou une autre valeur par défaut appropriée à votre application
            // ou vous pouvez afficher un message d'erreur
            echo "Le tableau est vide ou l'élément recherché n'existe pas.";
        }
        $userIdArray = $purchaseRepository->getUserIdArray($purchaseItemId);
        //dd($userIdArray);
        $userId = $userIdArray['userIdArray'];
     // dd($userId);


             // Récupérer l'élément de commande correspondant à l'ID fourni
         $user = $userRepository->find($userId);
         // dd($user);
         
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
            //dd($sommeTotalPayment);
            //reste à payer
            $paymentAmount = $totalAllPurchase - $sommeTotalPayment;
            
       //  dd($paymentAmount);
    
  
   
          $em = $this->getDoctrine()->getManager();
              // Create and save payment entity
          $payment = new Payment();
          $payment->setValue($paymentAmount / 100);
          // Créer un objet DateTimeImmutable avec le fuseau horaire de Paris
          $currentTime = new DateTimeImmutable('now', new DateTimeZone('Europe/Paris'));
          $payment->setCreated($currentTime);
          //dd($payment); 

          // Récupérer l'entité TypeOfPayment correspondant à 'stripe'
          $typeOfPayment = $em->getRepository(TypeOfPayment::class)->findOneBy(['title' => 'stripe']);
          //dd($typeOfPayment);
          $payment->setTypeOfPayments($typeOfPayment);
          // Récupérer l'achat de la commande (supposons que cela soit accessible directement)
          // Récupérer l'achat de la commande à partir du repository
          $purchase = $purchaseRepository->find($id);


          $purchaseItem = $purchase->getPurchaseItems()->first();
          // dd($purchaseItem);
          // Associer l'instance de paiement à l'achat de la commande
          $purchaseItem->addPayment($payment);
            //dd($purchaseItem);
          // Associer l'achat de la commande à l'instance de paiement
            $payment->addPurchaseItem($purchaseItem);

          
          // Associate the purchaseItem with the overall purchase
          $purchaseItem->setPurchase($purchase);

          

          // Persist and flush entities
          $em->persist($purchase);
          $em->persist($payment);
          $em->flush();
      
          //dd($purchase, $payment);
            
              //jr redirige 
                $this->addFlash('success', "Votre commande a bien été enregistrée et payée, un mail va vous être envoyé");
              return $this->redirectToRoute("app_purchase");


    }
}


