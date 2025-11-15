<?php

namespace App\Controller\Purchase;

use App\Entity\Purchase;
use App\Entity\PurchaseItem;
use App\Service\CartService;
use App\Purchase\PurchasePersister;
use App\Repository\PurchaseItemRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Core\Security;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;

class PurchaseConfirmationController extends AbstractController
{
    protected CartService $cartService;
    protected EntityManagerInterface $em;
    protected PurchasePersister $persister;
    protected Security $security;

    public function __construct(
        CartService $cartService,
        EntityManagerInterface $em,
        Security $security,
        PurchasePersister $persister
    ) {
        $this->cartService = $cartService;
        $this->em = $em;
        $this->persister = $persister;
        $this->security = $security;
    }

    /**
     * Vérifie la quantité totale commandée pour un item spécifique
     * 
     * @param PurchaseItemRepository $purchaseItemRepository
     * @param int $id ID de l'item de commande
     * @return int Quantité totale commandée
     */
    public function verifyCartItems(PurchaseItemRepository $purchaseItemRepository, int $id): int
    {
        // 4. Si oui, augmenter quantité
        // Je récupère la quantité
        $resultQuery = $purchaseItemRepository->getPurchaseQuantitySum($id);

        // Récupérer la somme des quantités
        $totalQuantity = isset($resultQuery[0]["SUM(`quantity`)"]) ? intval($resultQuery[0]["SUM(`quantity`)"]) : 0;

        // Retourner la quantité totale
        return $totalQuantity;
    }

    /**
     * @Route("/purchase/confirm", name="app_purchase_confirm")
     * @IsGranted("ROLE_USER", message="Vous devez être connecté pour confirmer une commande")
     */
    public function confirm(Request $request): \Symfony\Component\HttpFoundation\RedirectResponse
    {
        // Récupérer les détails du panier
        $cartItems = $this->cartService->getDetailedCartItems();

        // Vérification si le panier est vide
        if (count($cartItems) === 0) {
            $this->addFlash('warning', "Vous ne pouvez confirmer une commande avec un panier vide");
            return $this->redirectToRoute('cart_index');
        }

        // Créer une nouvelle commande Purchase
        $purchase = new Purchase();
        $purchase->setUser($this->security->getUser());
        // ... Autres détails à définir si nécessaire

        // Enregistrer la commande avec les items du panier
        $this->persister->storePurchase($purchase, $cartItems);

        // Redirection vers le formulaire de paiement
        return $this->redirectToRoute('purchase_payment_form', [
            'id' => $purchase->getId()
        ]);
    }
}
