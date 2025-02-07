<?php

namespace App\Repository;

use App\Entity\Purchase;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Purchase>
 *
 * @method Purchase|null find($id, $lockMode = null, $lockVersion = null)
 * @method Purchase|null findOneBy(array $criteria, array $orderBy = null)
 * @method Purchase[]    findAll()
 * @method Purchase[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class PurchaseRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Purchase::class);
    }

    public function save(Purchase $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(Purchase $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }


    //permet de recuperer les commandes concernant une session Activity donnée
//permet de recuperer les commandes concernant une session Activity donnée
 /*   public function findPurchaseDetailsSql($id)
    {

        // Obtient une connexion à la base de données
        $conn = $this->getEntityManager()->getConnection();

        $sql = '
        SELECT c.start, c.end FROM Activity c JOIN purchase_item pi ON c.id = pi.activitie_id JOIN purchase p ON pi.purchase_id = p.id WHERE p.id = :id;
            ';

        $resultSet = $conn->executeQuery($sql, ['id' => $id]);

        // Renvoie un tableau de tableaux (ensemble de données brutes)
        return $resultSet->fetchAllAssociative();

        // print permet ici afficher ensuite les dd
        //   print_r($purchaseDetails);

    }*/

    //permet de recuperer les commandes concernant une session Activity donnée
    public function findPurchaseDetails($id)
    {
        $qb = $this->createQueryBuilder('p')

           
            ->join('p.purchaseItems', 'pi') // jointure entre Purchase et PurchaseItem
            ->join('pi.activity',  'pic') // jointure entre PurchaseItem et Activity
          //  ->join('p.user', 'u') // jointure entre Purchase et User
          ->select('pic.start, pi.quantity, pi.total, pic.end,pi.activityName,pi.activityPrice')
            ->andWhere('p.id = :id') // condition pour le nom complet de l'utilisateur
            ->setParameter('id', $id);

        return $qb->getQuery()->getArrayResult();
    }


 //permet de recuperer les commandes concernant une session Activity donnée
 public function findPurchaseItemDetails($purchaseItemId)
 {
     $qb = $this->createQueryBuilder('p')

        
         ->join('p.purchaseItems', 'pi') // jointure entre Purchase et PurchaseItem
         ->join('pi.activity', 'pic') // jointure entre PurchaseItem et Activity
       //  ->join('p.user', 'u') // jointure entre Purchase et User
       ->select('pic.start, pi.quantity, pi.total, pic.end,pi.activityName,pi.activityPrice')
         ->andWhere('p.id = :purchaseItemId') // condition pour le nom complet de l'utilisateur
         ->setParameter('purchaseItemId', $purchaseItemId);

     return $qb->getQuery()->getArrayResult();
 }



 //permet de recuperer les commandes concernant une session Activity donnée
 public function findPurchaseItemIdArray($id)
 {
    return $this->createQueryBuilder('p')
        
         ->join('p.purchaseItems', 'pi') // jointure entre Purchase et PurchaseItem
        // ->join('pi.activity', 'pic') // jointure entre PurchaseItem et Activity
       //  ->join('p.user', 'u') // jointure entre Purchase et User
       ->select('pi.id as purchaseItemIdArray,pi.total')
         ->andWhere('p.id = :id') // condition pour le nom complet de l'utilisateur
         ->setParameter('id', $id)
         ->getQuery()
         ->getResult(); 

     return $qb->getQuery()->getArrayResult();
 }


    public function findAllPurchaseUserObjet($fullName)
    {
        return $this->createQueryBuilder('p')
            ->join('p.purchaseItems', 'pi') // jointure entre Purchase et PurchaseItem
            ->join('pi.activity', 'c') // jointure entre PurchaseItem et Activity
            ->join('p.user', 'u') // jointure entre Purchase et User
            ->andWhere('u.fullName = :fullName')
            ->setParameter('fullName', $fullName)
            ->getQuery()
            ->getResult(); // ou getSingleResult() si vous attendez un seul résultat
    }

     //recuperer les quantité commandées, nom et quantité
    // pour un calendrier donné
    public function findPurchasesUserActivity($fullName,$activityId)
    {

      return $this->createQueryBuilder('p')
          ->join('p.purchaseItems', 'pi') // jointure entre Purchase et PurchaseItem
          //->join('pi.payments','pip')
          ->select('c.id as activityId, p.id as purchaseId, u.id as userId, pi.id as purchaseItemId, c.start, c.end, c.title, u.fullName, pi.activityPrice, pi.quantity, pi.id, pi.total, p.status')
          ->join('pi.activity', 'c') // jointure entre PurchaseItem et Activity
          ->join('p.user', 'u') // jointure entre Purchase et User
          ->andWhere('u.fullName = :fullName') // condition pour le nom complet de l'utilisateur
          ->andWhere('c.id = :activityId') // condition pour l'ID de l'activité
          ->setParameter('fullName', $fullName)
          ->setParameter('activityId', $activityId)
          ->getQuery()
          ->getResult();
  }

    //recuperer les quantité commandées, nom et quantité
    // pour un calendrier donné
     public function findAllPurchaseUserByemail($email)
      {

        return $this->createQueryBuilder('p')
            ->join('p.purchaseItems', 'pi') // jointure entre Purchase et PurchaseItem
            ->join('pi.activity', 'c') // jointure entre PurchaseItem et Activity
            ->select('p.id as purchaseId,u.id as userId, c.id as activityId, c.start, c.end, c.title, 
            u.fullName, pi.activityPrice, pi.quantity, pi.id, pi.total, p.status, pi.id as purchaseItemId')
            ->join('p.user', 'u') // jointure entre Purchase et User
            ->andWhere('u.email = :email') // condition pour le nom complet de l'utilisateur
            ->setParameter('email', $email)
            ->getQuery()
            ->getResult();
    }

//recuperer les quantité commandées, nom et quantité
    // pour un calendrier donné
    public function findAllPurchaseUser($email)
    {

      return $this->createQueryBuilder('p')
          ->join('p.purchaseItems', 'pi') // jointure entre Purchase et PurchaseItem
          //->join('pi.payments','pip')
          ->select('p.id as purchaseId,u.id as userId, c.id as activityId, c.start, c.end, c.title, 
          u.fullName, pi.activityPrice, pi.quantity, pi.id, pi.total, p.status, pi.id as purchaseItemId')
          ->join('pi.activity', 'c') // jointure entre PurchaseItem et Activity
          ->join('p.user', 'u') // jointure entre Purchase et User
          ->andWhere('u.email = :email') // condition pour le nom complet de l'utilisateur
          ->setParameter('email', $email)
          ->getQuery()
          ->getResult();
  }



    public function findPurchaseItemIdByStatus($email)
      {
        return $this->createQueryBuilder('p')
        ->join('p.purchaseItems', 'pi') // jointure entre Purchase et PurchaseItem
        ->select('pi.id as purchaseItemId')
        ->join('pi.activity', 'c') // jointure entre PurchaseItem et Activity
        ->join('p.user', 'u') // jointure entre Purchase et User
        ->andWhere('p.status = :status') // condition pour le statut du Purchase
        ->setParameter('status', 'PENDING') // valeur du statut
        ->andWhere('u.email = :email') // condition pour le nom complet de l'utilisateur
        ->setParameter('email', $email)
        ->getQuery()
        ->getResult();
    }





      //recupere le userId
      public function getUserIdArray($purchaseItemId)
      {
          return $this->createQueryBuilder('p')
              ->join('p.user', 'pu') // jointure entre user et purchase
              ->join('p.purchaseItems', 'pui') // jointure entre user et purchase
              ->select('pu.id as userIdArray') // sélectionne la valeur du paiement
              ->where('pui.id = :purchaseItemId') // filtre sur l'ID de la purchaseItem
              ->setParameter('purchaseItemId', $purchaseItemId) // lie le paramètre
              ->getQuery()
              ->getSingleResult();
      }
 
 


    public function findAllPurchaseUserId($fullName)
    {

        $qb = $this->createQueryBuilder('p')
            ->join('p.purchaseItems', 'pi') // jointure entre Purchase et PurchaseItem
         //   ->join('pi.payments','pip')
            ->select('c.start, c.end, c.title, u.fullName, pi.quantity, pi.id as purchaseItemId, pi.total, p.status')
            ->join('pi.activity', 'c') // jointure entre PurchaseItem et Activity
            ->join('p.user', 'u') // jointure entre Purchase et User
            ->andWhere('u.fullName = :fullName') // condition pour le nom complet de l'utilisateur
            ->setParameter('fullName', $fullName);

        return $qb->getQuery()->getResult();


    }
    public function findId($id)
    {

        $qb = $this->createQueryBuilder('p')
           
            ->select('p.id')
            ->andWhere('p.id = :id') // condition pour le nom complet de l'utilisateur
            ->setParameter('id', $id);

        return $qb->getQuery()->getResult();


    }

  //recupere le userId
  public function getPurchaseIdArray($purchaseItemId)
  {
      return $this->createQueryBuilder('p')
          ->join('p.purchaseItems', 'pi') // jointure entre purchaseItem et purchase
          ->select('p.id as purchaseIdArray') // sélectionne la valeur du paiement
          ->where('pi.id = :purchaseItemId') // filtre sur l'ID de la purchaseItem
          ->setParameter('purchaseItemId', $purchaseItemId) // lie le paramètre
          ->getQuery()
          ->getResult();
  }











    /*//permet de recuperer les commandes concernant une session Activity donnée
        public function findPurchaseDetailsid($id)
        {

        // Obtient une connexion à la base de données
            $conn = $this->getEntityManager()->getConnection();

            $sql = '
            SELECT c.start, c.end FROM Activity c JOIN purchase_item pi ON c.id = pi.activitie_id JOIN purchase p ON pi.purchase_id = p.id WHERE p.id = :id;
                ';

            $resultSet = $conn->executeQuery($sql, ['id' => $id]);

            // Renvoie un tableau de tableaux (ensemble de données brutes)
            return $resultSet->fetchAllAssociative();

        // print permet ici afficher ensuite les dd
         //   print_r($purchaseDetails);

      } */



  //permet de recuperer les commandes concernant un user donné
 /* public function findAllPurchaseUser($fullName)
  {

  // Obtient une connexion à la base de données
      $conn = $this->getEntityManager()->getConnection();

      $sql = '
      SELECT c.start, c.end, c.title, u.full_name,  pi.quantity, pi.id, p.total, p.created_at, p.status
FROM purchase p
JOIN purchase_item pi ON p.id = pi.purchase_id
JOIN Activity c ON pi.activitie_id = c.id
JOIN user u ON p.user_id = u.id
WHERE u.full_name = :fullName;
          ';

      $resultSet = $conn->executeQuery($sql, ['fullName' => $fullName]);

      // Renvoie un tableau de tableaux (ensemble de données brutes)
      return $resultSet->fetchAllAssociative();

  // print permet ici afficher ensuite les dd
   //   print_r($purchaseDetails);

}*/










//permet de recuperer les commandes concernant un user donné
  /*  public function findAllPurchaseUserid($id)
    {

        // Obtient une connexion à la base de données
        $conn = $this->getEntityManager()->getConnection();

        $sql = '
      SELECT c.start, c.end, c.title, c.id, pi.quantity, p.total, p.created_at, p.status
FROM purchase p
JOIN purchase_item pi ON p.id = pi.purchase_id
JOIN Activity c ON pi.activitie_id = c.id
JOIN user u ON p.user_id = u.id
WHERE u.id = :id;
          ';

        $resultSet = $conn->executeQuery($sql, ['id' => $id]);

        // Renvoie un tableau de tableaux (ensemble de données brutes)
        return $resultSet->fetchAllAssociative();

        // print permet ici afficher ensuite les dd
        //   print_r($purchaseDetails);

    }
*/
  /*  public function deletePurchasesForUserAndActivitieId($fullName, $activitieId)
    {
        return $this->createQueryBuilder('p')
            ->delete()
            ->where('p.fullName = :fullName')
            ->andWhere('p.activitieId = :activitieId')
            ->setParameter('fullName', $fullName)
            ->setParameter('activitieId', $activitieId)
            ->getQuery()
            ->execute();
    }*/






//    /**
//     * @return Purchase[] Returns an array of Purchase objects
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

//    public function findOneBySomeField($value): ?Purchase
//    {
//        return $this->createQueryBuilder('p')
//            ->andWhere('p.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
