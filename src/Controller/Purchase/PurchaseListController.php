<?php

namespace App\Controller\Purchase;

use App\Entity\User;
use App\Repository\PurchaseRepository;
use App\Service\Formatdate;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;

class PurchaseListController extends AbstractController
{
    /**
     * @Route("/purchase", name="app_purchase")
     * @IsGranted("ROLE_USER", message="Vous devez être connecté pour accéder vos commandes")
     */
    public function index(PurchaseRepository $purchaseRepository, Formatdate $formatdateService): \Symfony\Component\HttpFoundation\Response
    {
        // Vérifier que l'utilisateur est bien connecté
        /** @var User $user */
        $user = $this->getUser();

        // Récupérer le nom complet et l'email
        $fullName = $user->getFullName();
        $email = $user->getEmail();

        // Récupérer tous les achats de l'utilisateur et les IDs des éléments non payés
        $listPurchaseItems = $purchaseRepository->findAllPurchaseUserByemail($email);
        $unPayedPurchaseItemIdArray = $purchaseRepository->findPurchaseItemIdByStatus($email);

        // Vérifier si un élément non payé existe
        $unPayedPurchaseItemId = !empty($unPayedPurchaseItemIdArray) ? $unPayedPurchaseItemIdArray[0]['purchaseItemId'] : null;

        // Tableau pour regrouper les items par activité
        $groupedItems = [];

        foreach ($listPurchaseItems as $item) {
            $activityId = $item['activityId'];

            if (!isset($groupedItems[$activityId])) {
                // Formater les dates
                $formattedStartDate = $formatdateService->formatCustomDate($item['start']);
                $formattedEndDate = $formatdateService->formatCustomDate($item['end']);

                // Initialiser l'élément regroupé
                $groupedItems[$activityId] = [
                    'activityId' => $activityId,
                    'start' => $formattedStartDate,
                    'end' => $formattedEndDate,
                    'title' => $item['title'],
                    'fullName' => $item['fullName'],
                    'activityPrice' => $item['activityPrice'],
                    'quantity' => 0,
                    'total' => 0,
                    'status' => $item['status'],
                    'purchaseId' => $item['purchaseId'],
                    'userId' => $item['userId'],
                    'purchaseItemId' => $item['purchaseItemId'],
                    'unPayedPurchaseItemId' => $unPayedPurchaseItemId,
                ];
            }

            // Additionner les quantités et les totaux
            $groupedItems[$activityId]['quantity'] += $item['quantity'];
            $groupedItems[$activityId]['total'] += $item['total'];

            // Vérification du statut
            if ($item['status'] === 'PENDING') {
                $groupedItems[$activityId]['status'] = 'PENDING';
            }
        }

        // Transformer en tableau indexé pour Twig
        $groupedItems = array_values($groupedItems);

        // Renvoyer les données à la vue
        return $this->render('purchase/index.html.twig', [
            'fullname' => $fullName,
            'groupedItems' => $groupedItems,
        ]);
    }
}
