<?php

namespace App\Controller\Admin;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Request;
use App\Entity\PurchaseItem;
use App\Entity\Purchase;
use App\Entity\User;
use App\Entity\Activity;
use App\Form\UserWithQuantityType;
use App\Service\SendMailService;
use Doctrine\Persistence\ManagerRegistry;
use App\Event\PurchaseSuccessEventStock;
use Symfony\Contracts\EventDispatcher\EventDispatcherInterface;

class AdminCalendarAddUserQuantityController extends AbstractController
{   
    private $managerRegistry;

    public function __construct(ManagerRegistry $managerRegistry)
    {
        $this->managerRegistry = $managerRegistry;
    }
    
    private function isStockValid(Activity $activity, int $quantity): bool
    {
        return $activity->getStock() >= $quantity;
    }

    #[Route('/admin/calendaradduserquantity/{activityId}/{newUserId}', name: 'admin_calendar_add_user_quantity', methods: ['GET', 'POST'])]
    public function calendarAddUserQuantity(Request $request, 
    $activityId, $newUserId, SendMailService $sendMailService, 
    EventDispatcherInterface $dispatcher): Response
    {
        // Manuellement récupérer l'entité Activity par son ID
        $activityRepository = $this->managerRegistry->getRepository(Activity::class);
        $activity = $activityRepository->find($activityId); // Utilise $activityId ici

        // Récupérer l'utilisateur
        $userRepository = $this->managerRegistry->getRepository(User::class);
        $user = $userRepository->find($newUserId);

        // Vérification si les entités sont valides
        if (!$activity || !$user) {
            throw $this->createNotFoundException('User or Activity not found.');
        }

        // Création des entités Purchase et PurchaseItem
        $purchase = new Purchase();
        $purchase->setUser($user);

        $activityPrice = $activity->getPrice();
        $activityCategoryTitle = $activity->getCategory()->getTitleCategory();
        $purchaseItem = new PurchaseItem();
        $purchaseItem->setActivityPrice($activityPrice);
        $purchaseItem->setActivityName($activity->getTitle());
        $purchaseItem->setActivityStart($activity->getStart());
        $purchaseItem->setActivityEnd($activity->getEnd());
        $purchaseItem->setActivityCategoryTitle($activityCategoryTitle);
        $purchaseItem->setActivity($activity);

        // Création du formulaire
        $form = $this->createForm(UserWithQuantityType::class, $purchaseItem);
        $isStockValid = true; // Initialisation de la variable

        // Traitement de la soumission du formulaire
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            // Récupération de la quantité depuis le formulaire
            $quantity = $purchaseItem->getQuantity();

            // Vérification de la validité du stock
            $isStockValid = $this->isStockValid($activity, $quantity);

            // Mise à jour de l'élément d'achat avec la quantité
            $purchaseItem->setQuantity($quantity);

            // Calcul du total
            $total = $activityPrice * $quantity;
            $purchaseItem->setTotal($total);

            // Association de l'élément d'achat à l'achat
            $purchaseItem->setPurchase($purchase);
            $purchase->addPurchaseItem($purchaseItem);

            // Lancement d'un événement pour mettre à jour le stock
            $purchaseEventStock = new PurchaseSuccessEventStock($purchase);
            $dispatcher->dispatch($purchaseEventStock, 'purchase.successStock');

            // Sauvegarde des entités dans la base de données
            $entityManager = $this->managerRegistry->getManager();
            $entityManager->persist($purchase);
            $entityManager->persist($purchaseItem);
            $entityManager->flush();

            // Envoi de l'email de confirmation
            $fromEmail = 'basenautique@jereservemonactivite.fr'; // Adresse IONOS autorisée
            $sendMailService->send(
                $fromEmail,
                $user->getEmail(),
                'Lien de paiement',
                'lien_payment',
                [
                    'user' => $user,
                    'purchase' => $purchase,
                    'purchaseItemId' => $purchaseItem->getId()
                ]
            );

            // Redirection après soumission réussie du formulaire
            return $this->redirectToRoute('app_admin_agenda');
        }
         // dd($activityId);
        // Rendu du formulaire
        return $this->render('admin/calendar/add_user_quantity.html.twig', [
            'form' => $form->createView(),
            'user' => $user,
            'activity' => $activity,
            'activityId' => $activityId,
            'isStockValid' => $isStockValid,
        ]);
    }
}
