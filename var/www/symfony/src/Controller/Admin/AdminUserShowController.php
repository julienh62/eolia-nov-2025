<?php

namespace App\Controller\Admin;

use App\Entity\PurchaseItem;
use App\Repository\PurchaseItemRepository;
use App\Repository\PurchaseRepository;
use App\Service\Formatdate;
use App\Repository\ActivityRepository;
use App\Service\SendMailService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use App\Entity\User;
use App\Repository\UserRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;


    #[Route('admin/')]
    class AdminUserShowController extends AbstractController
    {
    
        #[Route('usershow', name: 'app_showusers',  methods: ['GET'])]
        public function index(UserRepository $userRepo): Response
        {
            // Fetch user data from the repository
            $users = $userRepo->findAll();
    
            return $this->render('admin/admin_user/show/index.html.twig', [
                'users' => $users
            ]);
    
          
        }
    
    
        #[Route('usershowall/{fullName}', name: 'all_user_show')]
        public function showUser(User $user): Response
        {
            // Récupérez tous les purchases associés à ce user
        $purchases = $user->getPurchases();
    
        return $this->render('admin/admin_user/show/purchaseuser.html.twig', [
            'user' => $user,
            'purchases' => $purchases,
        ]);
        }
    
    
    #[Route('useridshowall/{id}/{activityId}', name: 'all_userid_show')]
        public function showUserId(User $user,$activityId, SendMailService $sendMailService,Formatdate $formatdateService,
         PurchaseRepository $purchaseRepository, ActivityRepository $activityRepository): Response
        {
           // dd($activityId);
         $fullName = $user->getFullName();
       // dd($fullName);
            $userId = $user->getId();
           // dd($userId);
         $listpurchaseItem = $purchaseRepository->findPurchasesUserActivity($fullName,$activityId);
        // dd($listpurchaseItem);
        $unPayedPurchaseItemIdArray = $purchaseRepository->findPurchaseItemIdByStatus($fullName);
        //dd($unPayedPurchaseItemIdArray);
        // Vérifie si le tableau $unPayedPurchaseItemIdArray n'est pas vide avant d'y accéder
        if (!empty($unPayedPurchaseItemIdArray)) {
            $unPayedPurchaseItemId = $unPayedPurchaseItemIdArray[0]['purchaseItemId'];
        } else {
            $unPayedPurchaseItemId = null;
        }
        
        // Make sure to check if $unPayedPurchaseItemIdArray is not empty before accessing its elements
        if (!empty($unPayedPurchaseItemIdArray)) {
            $unPayedPurchaseItemId = $unPayedPurchaseItemIdArray[0]['purchaseItemId'];
        } else {
            $unPayedPurchaseItemId = null;
        }
        //dd($unPayedPurchaseItemId);

         // Tableau regroupé
         $groupedItems = [];

         foreach ($listpurchaseItem as $item) {
             $activityId = $item['activityId'];

             if (!isset($groupedItems[$activityId])) {

                    // Format the dates
                    $formattedStartDate = $formatdateService->formatCustomDate($item['start']);
                    $formattedEndDate = $formatdateService->formatCustomDate($item['end']);


                 $groupedItems[$activityId] = [
                     'activityId' => $activityId,
                     'start' => $formattedStartDate,
                     'end' => $formattedEndDate,
                     'title' => $item['title'],
                     'fullName' => $item['fullName'],
                     'activityPrice' => $item['activityPrice'],
                     'quantity' => $item['quantity'],
                     'total' => $item['total'],
                     'status' => $item['status'],
                     'purchaseId' => $item['purchaseId'],
                     'userId' => $item['userId'],
                     'purchaseItemId' => $item['purchaseItemId'],
                     'unPayedPurchaseItemId' => $unPayedPurchaseItemId,
                    
                 ];
             }

            

             $groupedItems[$activityId]['quantity'] += $item['quantity'];
            // dd($groupedItems);
             $groupedItems[$activityId]['total'] += $item['total'];
            // dd($groupedItems);

            // Vérification du statut
             if ($item['status'] === 'PENDING') {
                 $groupedItems[$activityId]['status'] = 'PENDING';
             }
         }

         // Transformer le tableau associatif en un tableau indexé
         $groupedItems = array_values($groupedItems);
       // dd($groupedItems);
    

      

        

     
         return $this->render('admin/admin_user/show/purchaseuseridall.html.twig', [
             'fullname' => $fullName,
             'groupedItems' => $groupedItems,

         ]);
     

        
    
    }
        //envoi lien de paiement via id de la purchase
    /*    #[Route('calendarshowlienpaiement/{purchaseItemId}/{userId}',
            name: 'admin_calendar_show_lien_paiement')] 
        public function SendLienPayment(UserRepository $userRepository, PurchaseItemRepository $purchaseItemRepository, Request $request,
         $userId, $purchaseItemId,Purchaserepository $purchaseRepository, SendMailService $sendMailService): Response */

         #[Route('calendarshowlienpaiement/{purchaseItemId}/{userId}', name: 'admin_calendar_show_lien_paiement')] 
            public function SendLienPayment(
                UserRepository $userRepository, 
                PurchaseItemRepository $purchaseItemRepository, 
                Request $request,
                $userId, 
                $purchaseItemId,
                PurchaseRepository $purchaseRepository, 
                SendMailService $sendMailService
            ): Response {
               // Récupérer l'élément de commande correspondant à l'ID fourni
              $user = $userRepository->find($userId); 
              $fullName = $user->getFullName($userId);
          // dd($fullName);

          $email = $user->getEmail();
          //  dd($email);
            $purchaseList = $purchaseRepository->findAllPurchaseUser($email);
           //dd($purchaseList);

            $user = $userRepository->find($userId);
           // dd($user);   
             foreach ($purchaseList as $purchaseItem) {
    
           /*     $purchaseItemId = $purchaseItem['id']; */
             // dd($purchaseItemId);
             
               $purchaseIdArray = $purchaseRepository->getPurchaseIdArray($purchaseItemId);
              //  dd($purchaseIdArray);
               // Utilisation de array_column pour extraire les valeurs de "purchaseIdArray"
             //  $purchaseId = $purchaseIdArray[0]["purchaseIdArray"];
             
                // Réindexer le tableau pour s'assurer que l'élément recherché est à l'index 0
                $reindexedArray = array_values($purchaseIdArray);
                if (!empty($reindexedArray)) {
                    // Accéder à l'élément à l'index 0 du tableau réindexé
                    $purchaseId = $reindexedArray[0]["purchaseIdArray"];
                    // Faites quelque chose avec $purchaseItemId
                } else {
                    $purchaseId = null; // ou une autre valeur par défaut appropriée à votre application
                    // ou vous pouvez afficher un message d'erreur
                    echo "Le tableau est vide ou l'élément recherché n'existe pas.";
                }

                     //  dd($purchaseId , "purchaseId");



    
               $purchase = $purchaseRepository->find($purchaseId);
               //dd($purchase);
               $purchaseId = $purchase->getId(); 
              // dd($purchaseId);
                // Ajouter les valeurs de chaque commande au tableau $purchases, including calendar IDs
                $purchases[] = [
                   'id' => $purchaseId, // Include the purchase IDs
                ];
            //  dd($purchases);
               $fullName = $userRepository->getFullName($userId);
               //dd($fullName);
               // Inside your controller action
            // dd($purchaseItemId);
              //  $email = $userRepository->getEmail($userId);
                // Envoyer un e-mail de confirmation avec le mot de passe non haché
                    // ATTENTION Utilisez une adresse e-mail autorisée par IONOS comme expéditeur
             $fromEmail = 'basenautique@jereservemonactivite.fr'; // Adresse IONOS autorisée


                $sendMailService->send(
                    $fromEmail,
                    $user->getEmail(),
                    'lien de paiement',
                    'lien_payment',
                    ['user' => $user, 
                    'purchaseId' => $purchaseId,
                    'purchase' => $purchase, 
                    'purchaseItemId' => $purchaseItemId
                    ]

               
                );

              //  dd($purchase);
        //  dd($purchaseId); 
            // dd($user);
                // Redirect the user after successful form submission
                return $this->redirectToRoute('app_admin_agenda');
           // }
        }
    } 


    #[Route('useridshowallpurchase/{id}/{activityId}', name: 'all_userid_show_all')]
    public function showUserAllId(User $user,$activityId, SendMailService $sendMailService,Formatdate $formatdateService,
     PurchaseRepository $purchaseRepository, ActivityRepository $activityRepository): Response
    {
       // dd($activityId);
     $fullName = $user->getFullName();
      //dd($fullName);

      $email = $user->getEmail();
       //dd($email);

        $userId = $user->getId();
       // dd($userId);
     $listpurchaseItem = $purchaseRepository->findAllPurchaseUser($email);
    // dd($listpurchaseItem);
    $unPayedPurchaseItemIdArray = $purchaseRepository->findPurchaseItemIdByStatus($email);
    //dd($unPayedPurchaseItemIdArray);
    // Vérifie si le tableau $unPayedPurchaseItemIdArray n'est pas vide avant d'y accéder
    if (!empty($unPayedPurchaseItemIdArray)) {
        $unPayedPurchaseItemId = $unPayedPurchaseItemIdArray[0]['purchaseItemId'];
    } else {
        $unPayedPurchaseItemId = null;
    }
    
    // Make sure to check if $unPayedPurchaseItemIdArray is not empty before accessing its elements
    if (!empty($unPayedPurchaseItemIdArray)) {
        $unPayedPurchaseItemId = $unPayedPurchaseItemIdArray[0]['purchaseItemId'];
    } else {
        $unPayedPurchaseItemId = null;
    }
    //dd($unPayedPurchaseItemId);
    


            // Tableau regroupé
            $groupedItems = [];

            foreach ($listpurchaseItem as $item) {
                $activityId = $item['activityId'];

                if (!isset($groupedItems[$activityId])) {

                       // Format the dates
                       $formattedStartDate = $formatdateService->formatCustomDate($item['start']);
                       $formattedEndDate = $formatdateService->formatCustomDate($item['end']);


                    $groupedItems[$activityId] = [
                        'activityId' => $activityId,
                        'start' => $formattedStartDate,
                        'end' => $formattedEndDate,
                        'title' => $item['title'],
                        'fullName' => $item['fullName'],
                        'activityPrice' => $item['activityPrice'],
                        'quantity' => $item['quantity'],
                        'total' => $item['total'],
                        'status' => $item['status'],
                        'purchaseId' => $item['purchaseId'],
                        'userId' => $item['userId'],
                        'purchaseItemId' => $item['purchaseItemId'],
                        'unPayedPurchaseItemId' => $unPayedPurchaseItemId,
                       
                    ];
                }

               

                $groupedItems[$activityId]['quantity'] += $item['quantity'];
               // dd($groupedItems);
                $groupedItems[$activityId]['total'] += $item['total'];
               // dd($groupedItems);

               // Vérification du statut
                if ($item['status'] === 'PENDING') {
                    $groupedItems[$activityId]['status'] = 'PENDING';
                }
            }

            // Transformer le tableau associatif en un tableau indexé
            $groupedItems = array_values($groupedItems);
           
            //dd($groupedItems);
       

         



        
            return $this->render('admin/admin_user/show/purchaseuseridall.html.twig', [
                'fullname' => $fullName,
                'groupedItems' => $groupedItems,

            ]);
        

}



    }
    