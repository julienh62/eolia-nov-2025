<?php

namespace App\Purchase;

use DateTime;
use App\Entity\User;
use DateTimeImmutable;
use App\Entity\Purchase;
use App\Entity\PurchaseItem;
use App\Service\CartService;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Security\Core\Security;


class PurchasePersister
{

    protected $cartService;
    protected $security;
    protected $em;

    public function __construct(CartService $cartService, Security $security, EntityManagerInterface $em)
    {
        $this->cartService = $cartService;
        $this->security = $security;
        $this->em = $em;
    }

    public function storePurchase(Purchase $purchase) {
        $purchase->setUser($this->security->getUser());
         // ->setCreatedAt(new DateTime())
           //la date est dans entité purchase avec HasLifeCycleCallback function prepersist()

           //le total est dans entité purchase avec la fonction preFlush
           // et aussi dans PurchaseItem (function setPurchase modifiée)
        //  ->setTotal($this->cartService->getTotal());


        $this->em->persist($purchase);

        //lier la purchase avec les produits du panier
        foreach ($this->cartService->getDetailedCartItems() as $cartItem) {
            

            $purchaseItem = new PurchaseItem;
            $activity = $cartItem->activity;

               // Récupérer le titre de la catégorie
               $activityCategoryTitle = $cartItem->getCategoryTitle();
             // dd($activityCategoryTitle); // Débogage ici pour vérifier la valeur
   
    
             $purchaseItem->setPurchase($purchase)
             ->setActivity($cartItem->activity)
             ->setActivityName($cartItem->activity->getTitle())
             ->setQuantity($cartItem->quantity)
             ->setTotal($cartItem->getTotal())
            ->setActivityPrice($cartItem->activity->getPrice());
        
        $start = $purchaseItem->getActivity()->getStart();
        $end = $purchaseItem->getActivity()->getEnd();
        //dd($start);
        $purchaseItem->setActivityStart($start);
        $purchaseItem->setActivityEnd($end);
        $purchaseItem->setActivityCategoryTitle($activityCategoryTitle);
  
           //  dd($purchaseItem);

    
            $this->em->persist($purchaseItem);
        }
    
        $this->em->flush();
    }
}


