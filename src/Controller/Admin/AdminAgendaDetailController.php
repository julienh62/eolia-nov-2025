<?php

namespace App\Controller\Admin;

use App\Repository\CalendarRepository;
use App\Repository\ActivityRepository;
use App\Repository\UserRepository;
use App\Repository\PurchaseRepository;
use App\Repository\PurchaseItemRepository;
use App\Service\Formatdate;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class AdminAgendaDetailController extends AbstractController
{

    private function getAgendaDetails(int $id, CalendarRepository $calendarRepository,
    Formatdate $formatdateService, 
       UserRepository $userRepository, PurchaseRepository $purchaseRepository, 
       PurchaseItemRepository $purchaseItemRepository, 
       ActivityRepository $activityRepository ): array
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
        // Vérifier si c'est une activité et récupérer le prix
       $activityPrice = $activityRepository->getActivityPrice($id); 

       $activitie = $calendar->getCategory()->isActivity();
       $formattedStartDate = $formatdateService->formatCustomDate($calendar->getStart());
       $formattedEndDate = $formatdateService->formatCustomDate($calendar->getEnd());

      // Supposons que tu es déjà dans une action où $id est l'ID de l'activité et tu veux récupérer les informations nécessaires.

$activityPrice = $activityRepository->getActivityPrice($id); 

$activitie = $calendar->getCategory()->isActivity();
$formattedStartDate = $formatdateService->formatCustomDate($calendar->getStart());
$formattedEndDate = $formatdateService->formatCustomDate($calendar->getEnd());

$activityId = $id;
$formattedStartDate = $formatdateService->formatCustomDate($calendar->getStart());
$formattedEndDate = $formatdateService->formatCustomDate($calendar->getEnd());

// Récupérer les utilisateurs liés à cette activité
$users = $purchaseItemRepository->getUsersByActivity($activityId);
$userIds = array_column($users, 'userId');

// Récupérer les paiements et montants dus
$totalToPayByUsers = $purchaseItemRepository->getTotalAmountToPayByActivityAndUsers($activityId, $userIds);
$totalPaidByUsers = $userRepository->getTotalPaymentsByActivityAndUser($activityId, $userIds);

// Organisation des résultats par userId
$totals = [];
foreach ($totalToPayByUsers as $total) {
   $totals[$total['userId']] = [
       'totalToPay' => (int) $total['totalToPay'],
       'totalPaid' => 0,
       'remainingToPay' => 0
   ];
}

foreach ($totalPaidByUsers as $paid) {
   $totals[$paid['userId']]['totalPaid'] = (int) $paid['total'] * 100;
}

foreach ($totals as $userId => &$data) {
   $data['remainingToPay'] = $data['totalToPay'] - $data['totalPaid'];
}

// Récupération des achats liés à cette activité
$listpurchaseItem = $purchaseItemRepository->findPurchasesUserActivity($activityId);

// Regroupement des données
$groupedItems = [];
foreach ($listpurchaseItem as $purchaseItem) {
   $userId = $purchaseItem['userId'];
   $email = $purchaseItem['email'];
   $remainingToPay = $totals[$userId]['remainingToPay'] ?? 0;

   // Préparation du lien de paiement si le montant restant est supérieur à 0
   $paymentLink = null;
   if ($remainingToPay > 0) {
       // Construction de l'URL pour le lien de paiement avec les paramètres nécessaires
       $paymentLink = $this->generateUrl('admin_calendar_show_lien_paiement', [
           'userId' => $userId,
           'purchaseItemId' => $purchaseItem['purchaseItemId'],
           'remainingToPay' => $remainingToPay
       ]);
   }

   // Ajouter les données pour Twig, y compris le lien de paiement
   $groupedItems[] = [
       'activityId' => $purchaseItem['activityId'],
       'userId' => $purchaseItem['userId'],
       'purchaseItemId' => $purchaseItem['purchaseItemId'],
       'start' => $purchaseItem['start'],
       'end' => $purchaseItem['end'],
       'title' => $purchaseItem['title'],
       'fullName' => $purchaseItem['fullName'],
       'email' => $purchaseItem['email'],
       'activityPrice' => $purchaseItem['activityPrice'],
       'quantity' => $purchaseItem['quantity'],
       'total' => $purchaseItem['total'],
       'remainingToPay' => $remainingToPay,
       'paymentLink' => $paymentLink, // Ajouter le lien de paiement
   ];
}
//dd($groupedItems);
// Renvoi des données au template
return [
   'groupedItems' => $groupedItems
];
 }
}

#[Route('admin/agendadetail/{id}', name: 'admin_agenda_detail', methods: ['GET'])]
public function showusercalendarpurchase(
   $id,
   CalendarRepository $calendarRepository,
   Formatdate $formatdateService,
   UserRepository $userRepository,
   PurchaseRepository $purchaseRepository,
   PurchaseItemRepository $purchaseItemRepository,
   ActivityRepository $activityRepository
): Response {
   $calendar = $calendarRepository->find($id);
   if (!$calendar) {
       throw $this->createNotFoundException('Calendrier non trouvé.');
   }

   $formattedStartDate = $formatdateService->formatCustomDate($calendar->getStart());
   $formattedEndDate = $formatdateService->formatCustomDate($calendar->getEnd());

   // Fetch the additional data
   $agendaDetails = $this->getAgendaDetails(
       $id,
       $calendarRepository,
       $formatdateService,
       $userRepository,
       $purchaseRepository,
       $purchaseItemRepository,
       $activityRepository
   );

   return $this->render('admin/admin_agenda/detail.html.twig', array_merge([
       'calendar' => $calendar,
       'formattedStartDate' => $formattedStartDate,
       'formattedEndDate' => $formattedEndDate,
       'activityId' => $id,
       'activitie' => $calendar->getCategory()->isActivity()
   ], $agendaDetails)); // Merging data properly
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
}

