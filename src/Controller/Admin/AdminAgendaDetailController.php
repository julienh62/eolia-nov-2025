<?php

namespace App\Controller\Admin;

use App\Repository\CalendarRepository;
use App\Repository\ActivityRepository;
use App\Repository\UserRepository;
use App\Repository\PurchaseRepository;
use App\Repository\PurchaseItemRepository;
use App\Repository\PaymentRepository;
use App\Service\Formatdate;
use Doctrine\Common\Util\ClassUtils;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class AdminAgendaDetailController extends AbstractController
{
    #[Route('admin/agendadetail/{activityId}', name: 'admin_agenda_detail', methods: ['GET'])]
    public function showUserCalendarPurchase(
        int $activityId, // Type hint pour s'assurer que l'ID est un entier
        CalendarRepository $calendarRepository,
        Formatdate $formatdateService,
        UserRepository $userRepository,
        PaymentRepository $paymentRepository,
        PurchaseRepository $purchaseRepository,
        PurchaseItemRepository $purchaseItemRepository,
        ActivityRepository $activityRepository
    ): Response {
        // Retrieve the calendar object by activityId
        $calendar = $calendarRepository->find($activityId);
    
        // If the calendar does not exist, return a 404 error
        if (!$calendar) {
            throw $this->createNotFoundException('Calendrier non trouvé.');
        }

        $calendarType = ClassUtils::getClass($calendar); // Récupère la vraie classe
        //dd($calendarType);
        
        $activitie = $calendar->getCategory()->isActivity();
    
        // Vérifier si c'est une activité et récupérer le prix
        $activityPrice = $activityRepository->getActivityPrice($activityId);
    
        // Récupérer les utilisateurs associés à l'activité
        $users = $purchaseItemRepository->getUsersByActivity($activityId);
        $userIds = array_column($users, 'userId');
    
        // Récupérer tous les utilisateurs correspondants en une seule requête
        $userList = $userRepository->findBy(['id' => $userIds]);
    
        // Récupérer les informations de l'activité et des utilisateurs associés
        $results = $purchaseItemRepository->findQuantityActivity($activityId, $userIds);
        $resultsPayment = $paymentRepository->getDetailPaymentByActivity($activityId, $userIds);
    
        $totalsByUser = [];
        $valuesByUser = [];
    
        // Calculer la somme des "total" pour chaque userId
        foreach ($results as $entry) {
            $userId = $entry['userId'];
            $totalsByUser[$userId] = ($totalsByUser[$userId] ?? 0) + ($entry['total'] / 100);
        }
    
        // Calculer la somme des "value" pour chaque userId dans le deuxième tableau
        foreach ($resultsPayment as $entry) {
            $userId = $entry['userId'];
            $valuesByUser[$userId] = ($valuesByUser[$userId] ?? 0) + $entry['value'];
        }
    
        // Calculer RestToPay pour chaque userId
        $restToPay = [];
        foreach ($totalsByUser as $userId => $total) {
            $restToPay[$userId] = $total - ($valuesByUser[$userId] ?? 0);
        }
    
        // Regrouper les résultats par userId
        $groupedResults = [];
    
        foreach ($results as $entry) {
            $userId = $entry['userId'];
    
            if (!isset($groupedResults[$userId])) {
                $groupedResults[$userId] = [
                    'userId' => $userId,
                    'fullName' => $entry['fullName'],
                    'phone' => $entry['phone'],
                    'total' => 0,
                    'quantity' => 0,
                    'restToPay' => 0,
                    'start' => $entry['start'],
                    'end' => $entry['end'],
                    'title' => $entry['title'],
                    'activityPrice' => $entry['activityPrice'],
                ];
            } else {
                $groupedResults[$userId]['start'] = min($groupedResults[$userId]['start'], $entry['start']);
                $groupedResults[$userId]['end'] = max($groupedResults[$userId]['end'], $entry['end']);
            }
    
            $groupedResults[$userId]['total'] += $entry['total'];
            $groupedResults[$userId]['quantity'] += $entry['quantity'];
        }
    
        // Ajouter le restToPay pour chaque userId
        foreach ($restToPay as $userId => $amount) {
            if (isset($groupedResults[$userId])) {
                $groupedResults[$userId]['restToPay'] = $amount;
            }
        }
        //dd($groupedResults);
        // Passer les données à la vue
        return $this->render('admin/admin_agenda/detail.html.twig', [
            'calendar' => $calendar,
            'activitie' => $activitie,
            'activityId' => $activityId,
            'results' => $groupedResults,
            'calendarType' => $calendarType,
        ]);
    }


}
