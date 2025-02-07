<?php

namespace App\Controller\Admin;

use App\Entity\User;
use App\Repository\PurchaseRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;
use App\Service\Formatdate;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;
use Symfony\Component\Security\Core\Security;
use Symfony\Component\Security\Core\User\UserInterface;
use Twig\Environment;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;

class AdminPurchaseUserController extends AbstractController
{

    #[Route('admin/purchase/user/{id}', name: 'admin_user_purchase', methods: ['GET'])]
    public function index(User $user, $id, Formatdate $formatdateService,
    PurchaseRepository $purchaseRepository)
    {
        

        $fullName = $user->getFullName();
   // dd($fullName);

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
           // dd($groupedItems);
       

         



        
            return $this->render('admin/admin_user/show/purchaseuseridall.html.twig', [
                'fullname' => $fullName,
                'groupedItems' => $groupedItems,

            ]);
        

}
}

