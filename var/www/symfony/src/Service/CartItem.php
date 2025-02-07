<?php

namespace App\Service;

use App\Entity\Activity;

// Cartitem est une class qui sert à passer les parametres 
//et les propriétés nécessaires aux méthodes du cartService 

class CartItem {
    
    public $activity;
    public $quantity;
    public $stock;
    public $start;
    public $categoryTitle;
   


    public function __construct(Activity $activity, int $quantity, int $stock, $categoryTitle,  ?DateTime $start = null)
    {
        $this->activity = $activity;
        $this->quantity = $quantity;
        $this->stock = $stock;
      $this->start = $start;
        $this->categoryTitle = $categoryTitle;
      
    }
    public function getTotal(): int 
    {
        $price = $this->activity->getPrice();
        
        // Si le prix de l'activité est null, récupérez le prix par défaut de CategorySetting
        if ($price === null) {
            $categorySetting = $this->activity->getCategory()->getCategorySetting();
            $price = $categorySetting ? $categorySetting->getPrice() : 0;
            //dd($price);
        }
        
        // Assurez-vous que le prix calculé est un entier positif avant de le retourner
        return max(0, $price) * $this->quantity;
    }
    public function getCategoryTitle(): string
    {
        $categoryTitle = $this->activity->getCategory()->getTitleCategory();
        
     
        
        // Assurez-vous que le prix calculé est un entier positif avant de le retourner
        return  $categoryTitle;
    }
}