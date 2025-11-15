<?php

namespace App\Repository;

use App\Entity\PurchaseItem;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\DBAL\Connection;

/**
 * @extends ServiceEntityRepository<PurchaseItem>
 *
 * @method PurchaseItem|null find($id, $lockMode = null, $lockVersion = null)
 * @method PurchaseItem|null findOneBy(array $criteria, array $orderBy = null)
 * @method PurchaseItem[]    findAll()
 * @method PurchaseItem[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class PurchaseItemRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PurchaseItem::class);
    }

    public function save(PurchaseItem $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }
    

    public function remove(PurchaseItem $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }


    //recupere la quantitté de toutes les  commandes d'un calendrier
    public function getPurchaseQuantitySum($id)
     {
      return $this->createQueryBuilder('p')
       ->select('SUM(p.quantity) as quantity')
       ->andWhere('p.activity = :id')         
       ->setParameter('id', $id)
        ->getQuery()
        ->getSingleResult()
    ;
     }

       //recupere la quantitté de toutes les  commandes d'un calendrier
    public function getPurchaseQuantitySumActivity($activityId)
    {
     return $this->createQueryBuilder('p')
      ->select('SUM(p.quantity) as quantity')
      ->andWhere('p.activity = :activityId')         
      ->setParameter('activityId', $activityId)
       ->getQuery()
       ->getSingleResult()
   ;
    }


    //recupere les paiements d'une purchaseItem
 public function getPaymentPurchaseItem($id)
{
    return $this->createQueryBuilder('pi')
        ->join('pi.payments', 'pip') // jointure entre purchaseItem et payment
        ->join('pi.activity', 'pia') // jointure entre purchaseItem et activity
        ->select('pip.value, pip.created, pi.activityName,pi.quantity, pi.activityPrice, pia.start, pia.end') // sélectionne la valeur du paiement
        ->where('pi.id = :id') // filtre sur l'ID de la purchaseItem
        ->setParameter('id', $id) // lie le paramètre
        ->getQuery()
        ->getResult();
}

 //recupere le userId
 public function getPurchaseIdArray($id)
 {
     return $this->createQueryBuilder('pi')
         ->join('pi.purchase', 'pip') // jointure entre purchaseItem et purchaset
         ->select('pip.id as purchaseIdArray') // sélectionne la valeur du paiement
         ->where('pi.id = :id') // filtre sur l'ID de la purchaseItem
         ->setParameter('id', $id) // lie le paramètre
         ->getQuery()
         ->getSingleResult();
 }


    //recupere le userId
    public function getUserIdArray($id)
    {
        return $this->createQueryBuilder('pi')
            ->join('pi.purchase', 'pip') // jointure entre purchaseItem et payment
            ->join('pip.user', 'pipu') // jointure entre purchaseItem et activity
            ->select('pipu.id as userIdArray') // sélectionne la valeur du paiement
            ->where('pi.id = :id') // filtre sur l'ID de la purchaseItem
            ->setParameter('id', $id) // lie le paramètre
            ->getQuery()
            ->getSingleResult();
    }
  
 //recupere le userId
 public function getUserIdArrayById($id)
 {
     return $this->createQueryBuilder('p')
         ->join('p.purchase', 'pu') // jointure entre user et purchase
         ->join('pu.user', 'puu') // jointure entre user et purchase
         ->select('puu.id as userIdArray') // sélectionne l'id du user'
         ->where('p.id = :id') // filtre sur l'ID de la purchaseItem
         ->setParameter('id', $id) // lie le paramètre
         ->getQuery()
         ->getSingleResult();
 }



 public function getUsersByActivity($activityId): array
    {
        // Connexion à la base de données via EntityManager
        $conn = $this->getEntityManager()->getConnection();


        try {
            $conn->beginTransaction();
        // Requête SQL pure
        $sql = '
            SELECT u.id as userId
            FROM purchase_item pi
            JOIN purchase pu ON pi.purchase_id = pu.id
            JOIN user u ON pu.user_id = u.id
            WHERE pi.activity_id = :activityId
        ';

        $parameters = [
            'activityId' => $activityId

        ];
        
        $stmt = $conn->executeQuery($sql, $parameters);

        // Fetch the results as an associative array
        $results = $stmt->fetchAllAssociative();

        // Commit the transaction
        $conn->commit();

        return $results;

    } catch (\Doctrine\DBAL\Exception\DriverException $e) {
        // Log the error
        $this->logger->error('Database error: ' . $e->getMessage());

        // Roll back the transaction
        $conn->rollBack();

        // Re-throw the exception
        throw $e; 
    } catch (\Exception $e) {
        // Log the error
        $this->logger->error('An unexpected error occurred: ' . $e->getMessage());

        // Roll back the transaction
        $conn->rollBack();

        // Re-throw the exception
        throw $e;
    }
}

     //recuperer les quantité commandées, nom et quantité
    // pour un calendrier donné
    public function findQuantityActivity($activityId)
    {

      return $this->createQueryBuilder('pi')
          ->join('pi.purchase', 'pu') // jointure entre Purchase et PurchaseItem
          //->join('pi.payments','pip')
          ->select('c.id as activityId, pu.id as purchaseId, u.id as userId, pi.id as purchaseItemId,
           c.start, c.end, c.title, u.fullName,u.phone, pi.activityPrice, pi.quantity, pi.total, pu.status')
          ->join('pi.activity', 'c') // jointure entre PurchaseItem et Activity
          ->join('pu.user', 'u') // jointure entre Purchase et User
         // ->andWhere('u.fullName = :fullName') // condition pour le nom complet de l'utilisateur
          ->andWhere('c.id = :activityId') // condition pour l'ID de l'activité
         // ->setParameter('fullName', $fullName)
          ->setParameter('activityId', $activityId)
          ->getQuery()
          ->getResult();
  }


 public function findDetailActivityIds($activityIds)
  {
      return $this->createQueryBuilder('pi')
          ->join('pi.purchase', 'pu') // Jointure entre Purchase et PurchaseItem
          ->select('c.id as activityId, pu.id as purchaseId, u.id as userId, pi.id as purchaseItemId,
                   c.start, c.end, c.title, u.fullName, u.phone, pi.activityPrice, pi.quantity, pi.total, pu.status')
          ->join('pi.activity', 'c') // Jointure entre PurchaseItem et Activity
          ->join('pu.user', 'u') // Jointure entre Purchase et User
          ->andWhere('c.id IN (:activityIds)') // Utilisation de IN pour accepter plusieurs activityId
          ->setParameter('activityIds', $activityIds) // Passer le tableau d'activityIds
          ->getQuery()
          ->getResult();
  }
  


     //recuperer les quantité commandées, nom et quantité
    // pour un calendrier donné
    public function findPurchasesUserActivity($activityId)
    {

      return $this->createQueryBuilder('pi')
          ->join('pi.purchase', 'pu') // jointure entre Purchase et PurchaseItem
          //->join('pi.payments','pip')
          ->select('c.id as activityId, pu.id as purchaseId, u.id as userId, pi.id as purchaseItemId,
           c.start, c.end, c.title, u.fullName,u.email, pi.activityPrice, pi.quantity, pi.total, pu.status')
          ->join('pi.activity', 'c') // jointure entre PurchaseItem et Activity
          ->join('pu.user', 'u') // jointure entre Purchase et User
         // ->andWhere('u.fullName = :fullName') // condition pour le nom complet de l'utilisateur
          ->andWhere('c.id = :activityId') // condition pour l'ID de l'activité
         // ->setParameter('fullName', $fullName)
          ->setParameter('activityId', $activityId)
          ->getQuery()
          ->getResult();
  }

 //recuperer les quantité commandées, nom et quantité pur un user donné
// pour un calendrier donné
    public function getPurchaseActivitieUser($id)
    {
        $qb = $this->createQueryBuilder('pi')
            //->select('pi.purchase.id, user.fullName, pi.quantity')
            ->select('pi.quantity')
            ->join('pi.purchase', 'p1') // jointure entre purchaseitem et purchase
            ->join('p1.user', 'u')//jointure entr purchase et user
            ->andWhere('pi.activity = :id')
            ->andWhere('u.id = :id')
            ->setParameter('id', $id);
          //  ->setParameter('userId', $userId);
        //dd($qb);
        return $qb->getQuery()->getResult();


    }
    //recuperer les montants total à payer pour des user donné  pour une activitéId donné
    public function getTotalAmountToPayByActivityAndUsers(int $activityId, array $userIds): array
    {
        return $this->createQueryBuilder('pi') // 'pi' représente PurchaseItem
            ->select('u.id AS userId, SUM(COALESCE(pi.activityPrice, 0) * COALESCE(pi.quantity, 0)) AS totalpayment')
            ->innerJoin('pi.purchase', 'p') // Jointure avec Purchase
            ->innerJoin('p.user', 'u') // Jointure avec User
            ->where('pi.activity = :activityId')
            ->andWhere('u.id IN (:userIds)')
            ->setParameter('activityId', $activityId)
            ->setParameter('userIds', $userIds)
            ->groupBy('u.id')
            ->getQuery()
            ->getResult();
    }
    
    

  // Méthode pour récupérer les emails associés aux PurchaseItems d'une activité
  public function getEmailsByActivity($activityId)
  {
      $qb = $this->createQueryBuilder('pi')
          ->join('pi.purchase', 'p') // On joint la table PurchaseItem -> Purchase
          ->join('p.user', 'u') // On joint la table Purchase -> User
          ->where('pi.activity = :activityId') // On filtre par l'ID de l'activité
          ->setParameter('activityId', $activityId)
          ->select('u.email'); // On sélectionne seulement l'email de l'utilisateur

      return $qb->getQuery()->getResult(); // Retourne un tableau avec les emails
  }



// Récupérer les quantités commandées, nom, et quantité pour un calendrier donné et filtrer par plusieurs userIds
public function findQuantityActivityIds($activityId, array $userIds = [])
{
    $queryBuilder = $this->createQueryBuilder('pi')
        ->join('pi.purchase', 'pu')
        ->join('pi.activity', 'c')
        ->join('pu.user', 'u')
        ->select('c.id as activityId, pu.id as purchaseId, u.id as userId, pi.id as purchaseItemId, 
                 c.start, c.end, c.title, u.fullName, u.email, pi.activityPrice, pi.quantity, 
                 pi.total, pu.status') // Sélection de l'ID du paiement
        ->andWhere('c.id = :activityId')
        ->setParameter('activityId', $activityId);

    if (!empty($userIds)) {
        $queryBuilder->andWhere('u.id IN (:userIds)')
                     ->setParameter('userIds', $userIds);
    }

    return $queryBuilder->getQuery()->getResult();
}






public function deletePurchaseUsers($id, $userId)
{
    $conn = $this->getEntityManager()->getConnection();

    try {
        $conn->beginTransaction();

        $email = 'john doe';
        // Récupérer les informations sur les produits de la commande supprimée
        //$sql = 'SELECT activitie_id, quantity FROM `purchase_item` WHERE `purchase_id` = :id';
    /*   $sql = 'DELETE pi
FROM `purchase_item` pi
JOIN purchase p ON pi.purchase_id = p.id
JOIN user u ON p.user_id = u.id
WHERE pi.activitie_id = :id
   ';*/

       
       // $purchaseItems = $conn->executeQuery($sql, ['id' => $id])->fetchAll();
   //     $purchaseItems = $conn->executeQuery($sql, ['id' => $id, 'email' => $email])->fetchAll();

        // Mettre à jour le stock des produits
   //     foreach ($purchaseItems as $purchaseItem) {
    //        $activitieId = $purchaseItem['activitie_id'];
     //       $quantity = $purchaseItem['quantity'];

           // Récupérer la quantité en stock actuelle du produit
     //   $sql = 'SELECT stock FROM `Activity` WHERE `id` = :activitieId';
    //    $currentStock = $conn->executeQuery($sql, ['activitieId' => $activitieId])->fetchOne();


            // Mettre à jour le stock en soustrayant la quantité commandée
     //       $newStock = $currentStock + $quantity;

            // Mettre à jour le stock du produit dans la base de données
     //       $sql = 'UPDATE `Activity` SET `stock` = :newStock WHERE `id` = :activitieId';
      //      $conn->executeQuery($sql, ['newStock' => $newStock, 'activitieId' => $activitieId]);
    //    }

        // Suppression des enregistrements dans purchase_item
    //$sql = 'DELETE FROM `purchase_item` WHERE `purchase_id` = :id';
         $sql = 'DELETE pi
FROM `purchase_item` pi
JOIN purchase p ON pi.purchase_id = p.id
JOIN user u ON p.user_id = u.id
WHERE pi.activitie_id = :id
   ';

       // $conn->executeQuery($sql, ['id' => $id]);
      $conn->executeQuery($sql, ['id' => $id, 'user' => $userId])->fetchAllAssociative();
     //  JOIN user u ON p.user_id = u.' à la ligne 2
     
        // Commit de la transaction
        $conn->commit();
    } catch (\Exception $e) {
        // En cas d'erreur, annuler la transaction
        $conn->rollBack();
        throw $e; // Vous pouvez gérer l'erreur ici selon vos besoins
    }

}

    public function deletePurchaseUsersh($id,$userId)
    {
        $queryBuilder = $this->_em->createQueryBuilder(pi)
       // $qb = $this->createQueryBuilder('pi')
      //   $queryBuilder->delete(Purchaseitem::class, 'pi')
            //  ->delete(PurchaseItem::class,'pi');
           //   ->from(PurchaseItem::class, 'pi')

            ->join('pi.purchase', 'p') // jointure entre purchaseitem et purchase
            ->join('p.user', 'u')//jointure entr purchase et user
            ->andWhere('pi.activity = :id')
            ->andWhere('u.id = :id')
           ->setParameter('userId', $userId)
           ->setParameter('id', $id);

   // dd($qbgetQuery());
        $query = $queryBuilder->getQuery();

        return $query->execute();

    //return $qb->getQuery()->getResult();

}
    public function deletePurchaseUsersId()
    {
        $queryBuilder = $this->_em->createQueryBuilder();
        // $qb = $this->createQueryBuilder('pi')
        $queryBuilder->delete(Purchaseitem::class, 'pi');
            //  ->delete(PurchaseItem::class,'pi');
            //   ->from(PurchaseItem::class, 'pi')

       //     ->join('pi.purchase', 'p') // jointure entre purchaseitem et purchase
      //      ->join('p.user', 'u')//jointure entr purchase et user
         //   ->andWhere('pi.Activity = :id')
       //     ->andWhere('u.id = :id')
      //     ->setParameter('id', $id);

        // dd($qbgetQuery());
      //  $query = $queryBuilder->getQuery();
       return $queryBuilder->getQuery()->execute();
       // return $query->execute();



    }



// ...





//    /**
//     * @return PurchaseItem[] Returns an array of PurchaseItem objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('p')
//            ->andWhere('p.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('p.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }


}


