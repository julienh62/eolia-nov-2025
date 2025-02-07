<?php

namespace App\Controller\Purchase;

use App\Entity\User;
use App\Entity\PurchaseItem;
use App\Service\Formatdate;
use App\Repository\PurchaseRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;
use Symfony\Component\Security\Core\Security;
use Symfony\Component\Security\Core\User\UserInterface;
use Twig\Environment;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;

class PurchaseListController extends AbstractController
{

 

// ...
     /**
     * @Route("/purchase", name="app_purchase")
     * @IsGranted ("ROLE_USER", message ="Vous devez être connecté pour  accéder vos commandes" )
     */
    public function index(PurchaseRepository $purchaseRepository,Formatdate $formatdateService)
    {
           //il faut verifier que le user est bien connecté
        //grace à la classe security
            /** @var User */
        $user = $this->getUser();

        // Retrieve the user's full name and email
        $fullName = $user->getFullName();
        $email = $user->getEmail();

        // Retrieve all purchase items and unpaid purchase item IDs
        $listpurchaseItem = $purchaseRepository->findAllPurchaseUserByemail($email);
        $unPayedPurchaseItemIdArray = $purchaseRepository->findPurchaseItemIdByStatus($email);

        // Check if there are any unpaid purchase items and retrieve the first one if it exists
        $unPayedPurchaseItemId = !empty($unPayedPurchaseItemIdArray) ? $unPayedPurchaseItemIdArray[0]['purchaseItemId'] : null;

        // Grouped items array
        $groupedItems = [];

        foreach ($listpurchaseItem as $item) {
            $activityId = $item['activityId'];

            if (!isset($groupedItems[$activityId])) {
                // Format the dates
                $formattedStartDate = $formatdateService->formatCustomDate($item['start']);
                $formattedEndDate = $formatdateService->formatCustomDate($item['end']);

                // Initialize the grouped item with correct default values
                $groupedItems[$activityId] = [
                    'activityId' => $activityId,
                    'start' => $formattedStartDate,
                    'end' => $formattedEndDate,
                    'title' => $item['title'],
                    'fullName' => $item['fullName'],
                    'activityPrice' => $item['activityPrice'],
                    'quantity' => 0, // Initialize quantity to 0
                    'total' => 0, // Initialize total to 0
                    'status' => $item['status'],
                    'purchaseId' => $item['purchaseId'],
                    'userId' => $item['userId'],
                    'purchaseItemId' => $item['purchaseItemId'],
                    'unPayedPurchaseItemId' => $unPayedPurchaseItemId,
                ];
            }

            // Aggregate quantities and totals
            $groupedItems[$activityId]['quantity'] += $item['quantity'];
            $groupedItems[$activityId]['total'] += $item['total'];

            // Check and set the status to 'PENDING' if any item has this status
            if ($item['status'] === 'PENDING') {
                $groupedItems[$activityId]['status'] = 'PENDING';
            }
        }

        // Convert the associative array to an indexed array
        $groupedItems = array_values($groupedItems);

        // Render the template with the grouped items and full name
        return $this->render('purchase/index.html.twig', [
            'fullname' => $fullName,
            'groupedItems' => $groupedItems,
        ]);


    // ...
}





}

