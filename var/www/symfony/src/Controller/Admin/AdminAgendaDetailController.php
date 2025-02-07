<?php

namespace App\Controller\Admin;

use App\Entity\PurchaseItem;
use App\Service\CheckNumeric;
use App\Service\Formatdate;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\Calendar;
use App\Repository\CalendarRepository;
use App\Repository\PurchaseItemRepository;
use App\Repository\PurchaseRepository;
use App\Repository\UserRepository;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class AdminAgendaDetailController extends AbstractController
{
    #[Route('admin/agendadetail/{id}', name: 'admin_agenda_detail', methods: ['GET'])]
    public function showusercalendarpurchase(
        CalendarRepository $calendarRepository,
        Formatdate $formatdateService,
        Calendar $calendar,
        $id,
        Request $request,
        UserRepository $userRepository,PurchaseRepository $purchaseRepository,
        PurchaseItemRepository $purchaseItemRepository
    ): Response
     {
        // Définissez les variable
        $sommequantitecommande = null;
        $clientTotals = null;
        $userquery = null;
        $userId = null;
        $activityId = null; 
        $fullname = null;
        $fullName = null;
        $groupedItems = null;
     

        
        
        $categoryData = $calendarRepository->getCategoryImageById($id);
        $image = $categoryData['image'] ?? null;
        
        // Récupérer l'entité Calendar à partir de la base de données
        $calendar = $calendarRepository->find($id);
       //dd($calendar);
        // Vérifiez si c'est une activité
        $activitie = $calendar->getCategory()->isActivity();
       // dd($activitie);
        // Vérifier si l'entité a été trouvée
        if (!$calendar) {
            throw $this->createNotFoundException('Calendar not found');
        }
          // Obtenez le nom de la classe de l'entité Calendar
          $typeCalendar = (new \ReflectionClass($calendar))->getShortName();
       // dd($typeCalendar);

       if (!$activitie) {
        // Générer l'URL de la route avec l'ID
        $url = $this->generateUrl('admin_agenda_detail_staffschedule', ['id' => $id]);
       // dd(url);
        // Rediriger vers l'URL générée
        return new RedirectResponse($url);
    }





          $categoryData = $calendarRepository->getCategoryImage($id);
          
          $staffs = $calendar->getStaffs();
        
       
        if ($activitie = $calendar->getCategory()->isActivity()) {
            //dd($id);
            $activityId = $id;
            //dd($activityId);
        
                $purchaseItems = $purchaseItemRepository->findBy(['activity' => $calendar]);
            // dd($purchaseItems);
                // Si le prix de l'activité est null, définir le prix par défaut à partir de la catégorie
                if ($calendar->getPrice() === null) {
                    $category = $calendar->getCategory();
                    if ($category) {
                        $categorySetting = $category->getCategorySetting();
                        if ($categorySetting) {
                            // Définir le prix par défaut pour cette activité
                            $calendar->setPrice($categorySetting->getPrice());
                            // Enregistrer les modifications dans la base de données
                            $entityManager->flush();
                        }
                    }
                }
        
      
        
        // Formater les dates
        $formattedStartDate = $formatdateService->formatCustomDate($calendar->getStart());
        $formattedEndDate = $formatdateService->formatCustomDate($calendar->getEnd());
      
            $fullName = 'john Doe';
            $resultquery = $purchaseItemRepository->getPurchaseQuantitySum($id);
            $sommequantitecommande = $resultquery['quantity'];


            $users = $purchaseItemRepository->getUsersByActivity($activityId);
        //  dd($users);
                    
        // Initialize $userIds as an empty array
            $userIds = [];

            // Check if $users is not empty
            if (!empty($users)) {
                // Add each userId from the $users array to $userIds
                foreach ($users as $user) {
                    $userIds[] = $user['userId'];
                }
            }

            // Retrieve users corresponding to the IDs in $userIds
            $users = !empty($userIds) ? $userRepository->findBy(['id' => $userIds]) : [];


            // Afficher les utilisateurs récupérés
           //dd($user);
           $emails = [];
           foreach ($users as $user) {
               $emails[] = $user->getEmail();
           }

         
           // Maintenant, $emails contient les adresses email de tous les utilisateurs récupérés
          // dd($emails);

           $ids = [];
           foreach ($users as $user) {
               $ids[] = $user->getId();
           }
            //  dd($ids);


            // Step 1: Calculate payments and remaining amounts

            $userIds = [];
            foreach ($users as $user) {
                $userIds[] = $user->getId();
            }
            
            // Retrieve total payments by user
            $totalPayments = $userRepository->getPaymentUserIds($userIds);
            $totalPayeByUser = [];
            
            foreach ($totalPayments as $item) {
                $userId = $item['userId'];
                $value = $item['value'] * 100;
            
                if (!isset($totalPayeByUser[$userId])) {
                    $totalPayeByUser[$userId] = 0;
                }
            
                $totalPayeByUser[$userId] += $value;
            }
            
            // Retrieve total payment to pay by user
            $paymentsByUserToPay = [];
            $totalPaymentToPay = $userRepository->getPaymentToPayUserIds($userIds);
            
            foreach ($userIds as $userId) {
                $paymentsByUserToPay[$userId] = 0;
            }
            
            foreach ($totalPaymentToPay as $paymentToPay) {
                $userId = $paymentToPay['userId'];
                $totalToPay = $paymentToPay['totalapayer'];
                $paymentsByUserToPay[$userId] += $totalToPay;
            }
            
            // Calculate remaining payments by user
            $remainingPaymentsByUser = [];
            foreach ($userIds as $userId) {
                $totalToPay = isset($paymentsByUserToPay[$userId]) ? $paymentsByUserToPay[$userId] : 0;
                $totalPaid = isset($totalPayeByUser[$userId]) ? $totalPayeByUser[$userId] : 0;
                $remainingPaymentsByUser[$userId] = $totalToPay - $totalPaid;
            }
            
            // Step 2: Process purchase items
            
            $listpurchaseItem = $purchaseItemRepository->findPurchasesUserActivity($activityId);
            $unPayedPurchaseItemIdByEmail = [];
            
            foreach ($emails as $email) {
                // Find unpaid purchase item IDs for each email
                $unPayedPurchaseItemIds = $purchaseRepository->findPurchaseItemIdByStatus($email);
                $unPayedPurchaseItemIdByEmail[$email] = $unPayedPurchaseItemIds;
            }
            
            // Group purchase items by email
            $groupedItems = [];
            
            foreach ($listpurchaseItem as $item) {
                $email = $item['email'];
                $unPayedPurchaseItemIds = $unPayedPurchaseItemIdByEmail[$email] ?? [];
            
                if (!isset($groupedItems[$email])) {
                    // Format the dates
                    $formattedStartDate = $formatdateService->formatCustomDate($item['start']);
                    $formattedEndDate = $formatdateService->formatCustomDate($item['end']);
            
                     // Récupérer les informations sur les paiements restants pour cet utilisateur
                      $remainingPaymentForUser = $remainingPaymentsByUser[$item['userId']] ?? 0;
                
                      // Group results by email
                    $groupedItems[$email] = [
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
                        'unPayedPurchaseItemIdByEmail' => $unPayedPurchaseItemIds,
                        'remainingPaymentsByUser' => $remainingPaymentForUser,
                    ];
                }
            }
            
            // Output the final result for verification
        /*   dd([
                'remainingPaymentsByUser' => $remainingPaymentsByUser,
                'groupedItems' => $groupedItems
            ]);*/
                    
        
                // Votre code actuel pour traiter les activités
                // Assurez-vous d'initialiser $fullName et $groupedItems selon vos besoins
     
     
    
        return $this->render('admin/admin_agenda/detail.html.twig', [
            'fullname' => $fullName,
            'groupedItems' => $groupedItems,
            'typeCalendar' => $typeCalendar,
            'activitie' => $activitie,
            'calendar' => $calendar,
            'formattedStartDate' => $formattedStartDate,
            'formattedEndDate' => $formattedEndDate,
            'activityId' => $id,
            'remainingPaymentsByUser' => $remainingPaymentsByUser,
           
        ]);
        }
}
    #[Route('admin/agendalisttoprint/{id}', name: 'admin_agenda_list_print', methods: ['GET'])]
    public function calendarshowlistuserpurchase(
        CalendarRepository $calendarRepository,
        Formatdate $formatdateService,
        Calendar $calendar,
        $id,
        Request $request,
        UserRepository $userRepository,PurchaseRepository $purchaseRepository,
        PurchaseItemRepository $purchaseItemRepository
    ): Response
     {
        // Définissez les variable
        $sommequantitecommande = null;
        $clientTotals = null;
        $userquery = null;
        $userId = null;
        $activityId = null; 

     
              //dd($id);
              $activityId = $id;
              //dd($activityId);

             
        
        $categoryData = $calendarRepository->getCategoryImageById($id);
        $image = $categoryData['image'] ?? null;
        
        // Récupérer l'entité Calendar à partir de la base de données
        $calendar = $calendarRepository->find($id);
        
        // Vérifier si l'entité a été trouvée
        if (!$calendar) {
            throw $this->createNotFoundException('Calendar not found');
        }
        
        $purchaseItems = $purchaseItemRepository->findBy(['activity' => $calendar]);
        
        // Si le prix de l'activité est null, définir le prix par défaut à partir de la catégorie
        if ($calendar->getPrice() === null) {
            $category = $calendar->getCategory();
            if ($category) {
                $categorySetting = $category->getCategorySetting();
                if ($categorySetting) {
                    // Définir le prix par défaut pour cette activité
                    $calendar->setPrice($categorySetting->getPrice());
                    // Enregistrer les modifications dans la base de données
                    $entityManager->flush();
                }
            }
        }
        
        // Obtenez le nom de la classe de l'entité Calendar
        $typeCalendar = (new \ReflectionClass($calendar))->getShortName();
        
        $categoryData = $calendarRepository->getCategoryImage($id);
        
        $staffs = $calendar->getStaffs();
        
        $activitie = $calendar->getCategory()->isActivity();
        
        // Formater les dates
        $formattedStartDate = $formatdateService->formatCustomDate($calendar->getStart());
        $formattedEndDate = $formatdateService->formatCustomDate($calendar->getEnd());
        
        if ($activitie) {
            $fullName = 'john Doe';
            $resultquery = $purchaseItemRepository->getPurchaseQuantitySum($id);
            $sommequantitecommande = $resultquery['quantity'];


            $users = $purchaseItemRepository->getUsersByActivity($activityId);
         //   dd($users);
                    
            // Ajouter chaque userId du tableau $users à $userIds
            foreach ($users as $user) {
                $userIds[] = $user['userId'];
            }

            // Récupérer les utilisateurs correspondant aux IDs dans $userIds
            $users = $userRepository->findBy(['id' => $userIds]);

            // Afficher les utilisateurs récupérés
           //dd($user);
           $emails = [];
           foreach ($users as $user) {
               $emails[] = $user->getEmail();
           }
           
           // Maintenant, $emails contient les adresses email de tous les utilisateurs récupérés
          // dd($emails);
           
            $listpurchaseItem= $purchaseItemRepository->findPurchasesUserActivity($activityId);
          //  dd($listpurchaseItem);

          $unPayedPurchaseItemIdByEmail = [];

          foreach ($emails as $email) {
              // Trouver les achats non payés pour chaque adresse e-mail
              $unPayedPurchaseItemIds = $purchaseRepository->findPurchaseItemIdByStatus($email);
              
              // Associer les identifiants d'achat non payés à l'adresse e-mail correspondante
              $unPayedPurchaseItemIdByEmail[$email] = $unPayedPurchaseItemIds;
          }
          
          // Maintenant, $unPayedPurchaseItemIdByEmail contient les identifiants d'achat non payés séparés par adresse e-mail
         // dd($unPayedPurchaseItemIdByEmail);
    
             // Tableau regroupé
             $groupedItems = [];
    
             foreach ($listpurchaseItem as $item) {
                $email = $item['email'];

                // Retrieve unPayedPurchaseItemIdByEmail for this specific email
                $unPayedPurchaseItemIds = $unPayedPurchaseItemIdByEmail[$email] ?? [];
    
                 if (!isset($groupedItems[$email])) {
    
                        // Format the dates
                        $formattedStartDate = $formatdateService->formatCustomDate($item['start']);
                        $formattedEndDate = $formatdateService->formatCustomDate($item['end']);
    
                     //on regroupe tous les resultats par email pour eviter les repetitions
                     $groupedItems[$email] = [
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
                         'unPayedPurchaseItemIdByEmail' => $unPayedPurchaseItemIds,
                        
                     ];
                 }
    
                
    
                 $groupedItems[$email]['quantity'] += $item['quantity'];
                // dd($groupedItems);
                 $groupedItems[$email]['total'] += $item['total'];
                // dd($groupedItems);
    
                // Vérification du statut
                 if ($item['status'] === 'PENDING') {
                     $groupedItems[$email]['status'] = 'PENDING';
                 }
             }
    
             // Transformer le tableau associatif en un tableau indexé
             $groupedItems = array_values($groupedItems);
               // dd($groupedItems);
            }
    
        return $this->render('admin/admin_agenda/listtoprint.html.twig', [
            'fullname' => $fullName,
            'groupedItems' => $groupedItems,
            'typeCalendar' => $typeCalendar,
            'activitie' => $activitie,
            'calendar' => $calendar,
            'formattedStartDate' => $formattedStartDate,
            'formattedEndDate' => $formattedEndDate,
            'activityId' => $id,
        ]);
}


    #[Route('/admin/agendastaffschedule/{id}', name: 'admin_agenda_detail_staffschedule', methods: ['GET'])]
    public function index( $id, CalendarRepository $calendarRepository,
    Formatdate $formatdateService,
    Request $request,
    UserRepository $userRepository,PurchaseRepository $purchaseRepository,
    PurchaseItemRepository $purchaseItemRepository): Response
    {
       // dd($id);
          // Récupérer l'entité Calendar à partir de la base de données
        $calendar = $calendarRepository->find($id);
        
        // Vérifier si l'entité a été trouvée
        if (!$calendar) {
            throw $this->createNotFoundException('Calendar not found');
        }
        // Obtenez le nom de la classe de l'entité Calendar
        $typeCalendar = (new \ReflectionClass($calendar))->getShortName();
       //  dd($typeCalendar);

      
        $staffs = $calendar->getStaffs();
        //dd($staffs);

          // Formater les dates
          $formattedStartDate = $formatdateService->formatCustomDate($calendar->getStart());
          $formattedEndDate = $formatdateService->formatCustomDate($calendar->getEnd());
          
        return $this->render('admin/admin_agenda/staffschedule.html.twig', [
            'typeCalendar' => $typeCalendar,
            'calendar' => $calendar,
            'formattedStartDate' => $formattedStartDate,
            'formattedEndDate' => $formattedEndDate,
    
        ]);
    }


}