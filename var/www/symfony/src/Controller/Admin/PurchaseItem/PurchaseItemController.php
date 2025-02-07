<?php

namespace App\Controller\Admin\PurchaseItem;

use App\Entity\PurchaseItem;
use App\Entity\Purchase;
use App\Form\QuantityPurchaseItemType;
use App\Entity\User;
use App\Entity\Activity;
use App\Service\Formatdate;
use App\Form\PurchaseItemType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use App\Repository\PurchaseItemRepository;
use App\Repository\PurchaseRepository;
use App\Repository\UserRepository;
use App\Service\SendMailService;
use App\Repository\ActivityRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Event\PurchaseSuccessEventStock;
use Symfony\Contracts\EventDispatcher\EventDispatcherInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class PurchaseItemController extends AbstractController
{
 
    
    private function isStockValid(Activity $activity, int $quantity): bool
    {

        return $activity->getStock() >= $quantity;
    }
    
    #[Route('/admin/purchaseitem', name: 'app_purchase_item')]
    public function index(PurchaseItemRepository $purchaseItemRepository): Response
    {
        $purchaseItems = $purchaseItemRepository-> findAll(); 
      // dd($purchaseItems);

      
     

        return $this->render('admin/purchaseitem/index.html.twig', [
            'purchaseItems' => $purchaseItems,
        ]);
    }
    
    #[Route('/edit-purchaseitem-quantity/{id}/{activityId}', name: 'edit_purchase_item_quantity', methods: ['GET', 'POST'])]
    public function editPurchaseItem($id,$activityId, Request $request,PurchaseItemRepository
     $purchaseItemRepository, ActivityRepository $activityRepository, PurchaseItem $purchaseItem,
      SendMailService $sendMailService,EventDispatcherInterface $dispatcher,EntityManagerInterface $entityManager, 
      PurchaseRepository $purchaseRepository, UserRepository $userRepository): Response
    {
       // Récupérez la quantité commandé initiale
        $originalQuantity = $purchaseItem->getQuantity();
        //dd($originalQuantity);

        $userIdArray= $purchaseItemRepository->getUserIdArray($id);
        $userId = $userIdArray['userIdArray']; // Supposons que 'userId' est le nom de la colonne contenant l'identifiant utilisateur
        //  dd($userId,"userId" );

       // Récupérer le user
       $user = $userRepository->find($userId);
       // dd($user, "user");

       $purchaseItem = $purchaseItemRepository->find($id);
       $purchaseIdArray = $purchaseItemRepository->getPurchaseIdArray($id);
       //dd($purchaseIdArray);

       $purchaseId = $purchaseIdArray['purchaseIdArray']; // Supposons que 'purchaseId' est le nom de la colonne contenant l'identifiant utilisateur
       //  dd($purchaseId,"purchaseId" );

      // Récupérer le purchase
       $purchase = $purchaseRepository->find($purchaseId);
       //dd($purchase, "purchase");
               
         // Create an instance of the Purchase and PurchaseItem entities
         $purchase = new Purchase();
         $purchase->setUser($user);  
        $activity = $activityRepository->find($activityId);
        //$stock = $activity->getStock();
       //dd($quantity;

        // Get the calendar price from the fetched Calendar entity
        $activityPrice = $activity->getPrice();

        $activityCategoryTitle = $activity->getCategory()->getTitleCategory();
        //  dd($activityCategoryTitle);
        $purchaseItem = new PurchaseItem();
        $purchaseItem->setActivityPrice($activityPrice);
        $purchaseItem->setActivityName($activity->getTitle());
        $purchaseItem->setActivityStart($activity->getStart());
        $purchaseItem->setActivityEnd($activity->getEnd());
        $purchaseItem->setActivityCategoryTitle($activityCategoryTitle);
        // $purchaseItem->setCalendarStock($calendar->getStock()); 
        $purchaseItem->setActivity($activity);




         //dd($originalQuantity);
        // Créez le formulaire en utilisant le formulaire QuantityPurchaseItemType
        $form = $this->createForm(QuantityPurchaseItemType::class, $purchaseItem);
        $isStockValid = true; // Initialize the variable

        // Gérez la soumission du formulaire
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

          
            // Get the quantity from the form data
            $quantity = $purchaseItem->getQuantity();
            $purchaseItemId = $purchaseItem->getId();
       // dd($quantitypurchaseItem);
        
                    // Calculate the isStockValid value based on your validation logic
                    $isStockValid = $this->isStockValid($activity, $quantity);
                // dd($isStockValid);

                $purchaseItem->setActivityCategoryTitle($activityCategoryTitle);
                // Update the PurchaseItem entity with the quantity

               $purchaseItem->setQuantity($quantity);

                    // Calcul du total
                    $total = $activityPrice * $quantity;
                //dd($total);
                // $purchase->setTotal($total);

                $purchaseItem->setTotal($total);
                //   dd($purchase);            //  dd($total);
      

         

            // Associate the purchase item with the purchase
          $purchaseItem->setPurchase($purchase);
          // dd($purchaseItem);
           
         //   dd($purchase);
            //  the purchase item to the purchase
            $purchase->addPurchaseItem($purchaseItem);

                    //Lancer un evnmnt qui permet
        // de decrementer le stock de produit
        // purchase.successStock est le nom donné à l'evnmnt (dossier Event)
         $purchaseEventStock = new PurchaseSuccessEventStock($purchase);
         $dispatcher->dispatch($purchaseEventStock, 'purchase.successStock');

           // Vérifiez si la quantité a diminué ou augmenté
           if ($quantity < 0) {
            // Mettez à jour le statut de la Purchase à PAID
           $purchase->setStatus('PAID');
       } elseif ($quantity > 0) {
            // Mettez à jour le statut de la Purchase à PENDING
           $purchase->setStatus('PENDING');
       }



            // Persist the entities to the database
           
            $entityManager->persist($purchase);
            $entityManager->persist($purchaseItem);
           // $entityManager->persist($calendar);
            $entityManager->flush();

            // Récupérer l'identifiant de l'élément d'achat après la persistance
              $purchaseItemId = $purchaseItem->getId();


               // attention Utilisez une adresse e-mail autorisée par IONOS comme expéditeur
               $fromEmail = 'basenautique@jereservemonactivite.fr'; // Adresse IONOS autorisée

               // Envoyer un e-mail de confirmation avec le mot de passe non haché
               $sendMailService->send(
                  $fromEmail,
                $user->getEmail(),
                'Lien de paiement',
                'lien_payment',
                [
                    'user' => $user, 
                'purchase' => $purchase,
                'purchaseItemId' => $purchaseItemId 
                ]
            );



            // Redirect the user after successful form submission
            return $this->redirectToRoute('app_admin_agenda');
        }

      


        // Rendez le template avec le formulaire
        return $this->render('admin/purchaseitem/edit_quantity.html.twig', [
            'form' => $form->createView(),
           // 'stock' => $stock,
            'isStockValid' => $isStockValid,
            'activity' => $activity,

        ]);
    }

    
    


#[Route('/admin/purchaseitem/{id}', name: 'app_purchase_item_show')]
public function show(PurchaseItem $purchaseItem, EntityManagerInterface $entityManager): Response
{
       // Récupération de l'id de Calendar associée à l'entité PurchaseItem
       $activityId = $purchaseItem->getActivity()->getId();
       //dd($activityId);
        // Récupérer le Calendar correspondant depuis la base de données
        $activity= $entityManager->getRepository(Activity::class)->find($activityId);
       //dd($calendar);
  
     $quantity = $purchaseItem->getQuantity();
    // dd($quantity);

     $stock = $activity->getStock();

    // dd($stock);


 
       
    return $this->render('admin/purchaseitem/show.html.twig', [
        'purchaseItem' => $purchaseItem,
        'activity' => $activity,
        'stock' => $stock,
        'quantity' =>  $quantity
       
       
    ]);
}

#[Route('/admin/purchaseitem/update/{id}', name: 'app_purchase_item_update')]
public function update(PurchaseItem $purchaseItem, Request $request, EntityManagerInterface $em, 
PurchaseItemRepository $purchaseItemRepository,EventDispatcherInterface $dispatcher,
UserRepository $userRepository, SendMailService $sendMailService,Formatdate $formatdate, ActivityRepository $activityRepository, $id): Response
{

    if (!$purchaseItem) {
        throw $this->createNotFoundException('Purchase item not found');
    }
        // Récupération de l'id de Calendar associée à l'entité PurchaseItem
        $activityId = $purchaseItem->getActivity()->getId();    
         //dd($activityId);
        // Récupérer le Calendar correspondant depuis la base de données
        $activity= $em->getRepository(Activity::class)->find($activityId);
        //dd($calendar);

     // Récupération de l'id de la Purchase associée à l'entité PurchaseItem
       $purchaseId = $purchaseItem->getPurchase()->getId();
      //dd($purchaseId);

      $purchaseItemQuantity = $purchaseItem->getQuantity();
       // dd($purchaseItemQuantity);


        // Récupérer le Purchase correspondant depuis la base de données
        $purchase = $em->getRepository(Purchase::class)->find($purchaseId);
        // dd($purchase);

        // Récupérer la  quantité en stock
        $oldStock = $activity->getStock($activityId);
        //dd($oldStock);

      


       // Récupérer le Purchase correspondant depuis la base de données
      $purchase = $em->getRepository(Purchase::class)->find($purchaseId);
      // dd($purchase);


     $titleCategoryArray = $activityRepository->findTitleByActivityId($activityId);
      // dd($titleCategoryArray);

        // Extraire les valeurs de "titleCategory"
    $categories = array_column($titleCategoryArray, 'titleCategory');

    // Supprimer les doublons
    $uniqueCategories = array_unique($categories);

    // Convertir en chaîne de caractères
    $titleCategory = implode(', ', $uniqueCategories);
    //dd($titleCategory);

 
        // Pass the titleCategory to the form
        $form = $this->createForm(PurchaseItemType::class, $purchaseItem, [
            'titleCategory' => $titleCategory,
            'activityRepository' => $activityRepository,
            'purchaseItemQuantity'    =>  $purchaseItemQuantity
        ]);
   // $form = $this->createForm(PurchaseItemType::class, $purchaseItem);


    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {
        $newActivityId = $form->get('new_date')->getData(); // Supposons que l'identifiant de l'activité est un entier
        $newActivity = $activityRepository->find($newActivityId); // Récupérer l'objet Activity correspondant à partir de la base de données
        
        // Vérifiez si une activité a été sélectionnée
        if ($newActivity) {
            // Increment stock for the old activity
            $oldStock = $activity->getStock();
                $activity->incrementStock($purchaseItemQuantity);
                $newStock = $activity->getStock();
                // Debugging
               // dd($oldStock, $newStock);
        
          // Decrement stock for the new activity
         $newActivityOldStock = $newActivity->getStock();
      //    $newActivity->decrementStock($purchaseItemQuantity);
          $newActivityNewStock = $newActivity->getStock();
          // Debugging
          //dd($newActivityOldStock, $newActivityNewStock); 


            // Set the new activity to the purchase item
            $purchaseItem->setActivity($newActivity);
            $purchaseItem->setCalendar($newActivity);
            $purchaseItem->setPurchase($purchase);
            $purchase->addPurchaseItem($purchaseItem);

            $purchaseEventStock = new PurchaseSuccessEventStock($purchase);
            $dispatcher->dispatch($purchaseEventStock, 'purchase.successStock');

            $em->persist($activity);  // Persist old activity
            $em->persist($newActivity); 
            $em->persist($purchaseItem);
            $em->flush();

            /*** pour email **/ 

            $userIdArray= $purchaseItemRepository->getUserIdArray($id);
            $userId = $userIdArray['userIdArray']; // Supposons que 'userId' est le nom de la colonne contenant l'identifiant utilisateur
            //  dd($userId,"userId" );

            // Récupérer le user
            $user = $userRepository->find($userId);
            // dd($user, "user");
            // Récupérer l'identifiant de l'élément d'achat après la persistance
            $purchaseItemId = $purchaseItem->getId();


            // attention Utilisez une adresse e-mail autorisée par IONOS comme expéditeur
            $fromEmail = 'basenautique@jereservemonactivite.fr'; // Adresse IONOS autorisée

            // Envoyer un e-mail de confirmation avec le mot de passe non haché
            $sendMailService->send(
            $fromEmail,
            $user->getEmail(),
            'Changement de date',
            'new_date',
            [
            'user' => $user, 
            'purchase' => $purchase,
            'purchaseItemId' => $purchaseItemId 
            ]
            );
            



            $this->addFlash('success', 'Purchase item updated successfully');

            return $this->redirectToRoute('app_admin_agenda');
        } else {
            $purchaseItem->setActivity(null);
        }
    }

   // $purchaseItems = $purchaseItemRepository->findAll();

    return $this->render('admin/purchaseitem/update.html.twig', [
        'form' => $form->createView(),
        'purchaseItem' => $purchaseItem,
       // 'purchaseItems' => $purchaseItems,
        'formatdate' => $formatdate,
    ]);

}
    
#[Route('/admin/purchaseitemdelete/{id}', name: 'delete_purchaseitem')]
public function delete( PurchaseItem $purchaseItem,$id ,
PurchaseItemRepository $purchaseItemRepository, EntityManagerInterface $em): Response
{
    // Récupérer la quantité associée à l'élément de commande
   $quantityPurchase = $purchaseItem->getQuantity();   
   //dd($quantityPurchase);

   //recuperer le stock du calendar
   $calendarPurchaseStock = $purchaseItem->getActivity()->getStock();
   //dd($calendarPurchaseStock);

   // Calculer le nouveau stock du calendrier après la suppression de cet achat
   $newCalendarStock = $calendarPurchaseStock + $quantityPurchase;

   // Mettre à jour le stock du calendrier avec la nouvelle valeur
   $purchaseItem->getActivity()->setStock($newCalendarStock);

   $em->flush();

   $purchaseItemRepository->remove($purchaseItem, true);
  // dd($purchaseItems);
  return $this->redirectToRoute('app_purchase_item', [], Response::HTTP_SEE_OTHER);
}
}
