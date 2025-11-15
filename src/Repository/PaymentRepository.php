<?php

namespace App\Repository;

use App\Entity\Payment;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Psr\Log\LoggerInterface;

/**
 * @extends ServiceEntityRepository<Payment>
 *
 * @method Payment|null find($id, $lockMode = null, $lockVersion = null)
 * @method Payment|null findOneBy(array $criteria, array $orderBy = null)
 * @method Payment[]    findAll()
 * @method Payment[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class PaymentRepository extends ServiceEntityRepository
{
    private LoggerInterface $logger;

    // Inject the logger in the constructor
    public function __construct(ManagerRegistry $registry, LoggerInterface $logger)
    {
        parent::__construct($registry, Payment::class);
        $this->logger = $logger;
    }


   
    public function getDailyPaiement(\DateTimeImmutable $startOfDay)
    {
        return $this->createQueryBuilder('p')
            ->join('p.TypeOfPayments', 'pt')
            ->join('p.PurchaseItems', 'pu')
            ->join('pu.purchase', 'pup')
            ->join('pup.user', 'pupu')
            ->select('p.value', 'pt.title', 'pupu.fullName', 'pupu.email', 'p.created')
            ->where('p.created >= :startOfDay')
            ->setParameter('startOfDay', $startOfDay)
            ->getQuery()
            ->getResult();
    }
    
            /**
            * @return Payment[] Returns an array of Calendar objects
            */
           public function filter($filter, $begin, $end, $id): array
           {
               $conn = $this->getEntityManager()->getConnection();
           
               try {
                   $conn->beginTransaction();
           
                   $sql = 'SELECT pay.*
                           FROM payment pay
                           WHERE pay.created >= :begin
                           AND pay.created <= :end';
           
                   $parameters = [
                       'begin' => $begin,
                       'end' => $end,
                      
           
                   ];
           
                       // Vérifiez si l'ID est spécifié, si oui, ajoutez la condition à la requête
                       if ($id !== null) {
                           $sql .= ' AND pay.id = :id';
                           $parameters['id'] = $id;
                       }
           
                
                       // Before executing the query
           //dump($sql);
       /*    dump([
               'begin' => $begin,
               'end' => $end,
         
           ]); */
           
           $stmt = $conn->executeQuery($sql, [
               'begin' => $begin,
               'end' => $end,
             
              
           ]); 
           
           // ...
           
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
      
           
   // recuperer info des resultats paiements filtrés filter()        
           public function getDetailPaymentsFilter($paymentsFilters, $ids)
           {
           
               return $this->createQueryBuilder('p')
                  //->select('pi.purchase.id, user.fullName, pi.quantity')
                 
                   ->join('p.PurchaseItems', 'pui') // jointure entre payment et purchaseItem 
                   ->join('pui.purchase', 'puip') // jointure entre purchaseitem et purchase
                   ->join('puip.user', 'puipu') // jointure entre payment et user 
                   ->join('p.TypeOfPayments', 'pt') // jointure entre payment et typeOfpayment
                   ->select('p.value, p.created, pt.title, p.id,
                    puipu.fullName, puipu.id as userId, puipu.email')
                   ->andWhere('p.id IN (:ids)')
                   ->setParameter('ids', $ids)
                   ->getQuery()
                   ->getResult();
           
           }

           
// pour un calendrier donné
public function getDetailPaymentByActivity(int $activityId, array $userIds = [])
{
    $qb = $this->createQueryBuilder('p')
        ->join('p.PurchaseItems', 'pui')
        ->join('pui.purchase', 'puip')
        ->join('puip.user', 'puipu')
        ->join('p.TypeOfPayments', 'pt')
        ->select('p.value, p.created, pt.title, puipu.fullName, puipu.id as userId, puipu.email')
        ->andWhere('pui.activity = :activityId')
        ->setParameter('activityId', $activityId);

    // Si on veut filtrer par utilisateurs spécifiques
    if (!empty($userIds)) {
        $qb->andWhere('puipu.id IN (:userIds)')
           ->setParameter('userIds', $userIds);
    }

    return $qb->getQuery()->getResult();
}


// pour un calendrier donné
public function getDetailPaymentByActivityUser(int $activityId, ?int $userId = null)
{
    $qb = $this->createQueryBuilder('p')
        ->join('p.PurchaseItems', 'pui')
        ->join('pui.purchase', 'puip')
        ->join('puip.user', 'puipu')
        ->join('p.TypeOfPayments', 'pt')
        ->select('p.value, p.created, pt.title, puipu.fullName, 
        puipu.id as userId, puipu.email, pui.id as activityId')
        ->where('pui.activity = :activityId')  // On filtre directement avec le bon activityId
        ->setParameter('activityId', $activityId);

    // Filtrer par utilisateur spécifique si un ID est fourni
    if (!empty($userId)) {
        $qb->andWhere('puipu.id = :userId')
           ->setParameter('userId', $userId);
    }

    return $qb->getQuery()->getResult();
}

public function getDetailPaymentByActivityUserIds(array $activityIds, ?int $userId = null)
{
    $qb = $this->createQueryBuilder('p')
        ->join('p.PurchaseItems', 'pui')
        ->join('pui.purchase', 'puip')
        ->join('puip.user', 'puipu')
        ->join('p.TypeOfPayments', 'pt')
        ->join('pui.activity', 'a') // Jointure avec l'entité Activity
        ->select('p.value, p.created, pt.title, puipu.fullName, 
                  puipu.id as userId, puipu.email, a.id as activityId') // Utiliser a.id pour activityId
        ->where('a.id IN (:activityIds)')  // Filtrer par les activityIds
        ->setParameter('activityIds', $activityIds);  // Passer le tableau des activityIds

    // Filtrer par utilisateur spécifique si un ID est fourni
    if (!empty($userId)) {
        $qb->andWhere('puipu.id = :userId')
           ->setParameter('userId', $userId);
    }

    return $qb->getQuery()->getResult();
}






//recuperer les quantité commandées, nom et quantité
// pour un calendrier donné
public function getDetailPayment($id)
{

    return $this->createQueryBuilder('p')
       //->select('pi.purchase.id, user.fullName, pi.quantity')
      
        ->join('p.PurchaseItems', 'pui') // jointure entre payment et user 
        ->join('pui.purchase', 'puip') // jointure entre payment et user 
        ->join('puip.user', 'puipu') // jointure entre payment et user 
        ->join('p.TypeOfPayments', 'pt') // jointure entre purchaseitem et payment
        ->select('p.value, p.created, pt.title, puipu.fullName, puipu.id as userId, puipu.email')
        ->andWhere('p.id = :id')
        ->setParameter('id', $id)
        ->getQuery()
        ->getResult();

}
public function getAllPayment($fullName)
{
    return $this->createQueryBuilder('p')
        ->join('p.PurchaseItems', 'pui') // Join between Payment and PurchaseItems
        ->join('pui.purchase', 'puip') // Join between PurchaseItems and Purchase
        ->join('puip.user', 'puipu') // Join between Purchase and User
        ->join('p.TypeOfPayments', 'pt') // Join between Payment and TypeOfPayments
        ->select('pui.activityStart, pui.activityPrice, pui.activityCategoryTitle, pui.quantity, pui.total, p.value, p.created, pt.title, puipu.fullName')
        ->andWhere('puipu.fullName = :fullName') // Filter by fullName
        ->setParameter('fullName', $fullName) // Correctly set parameter
        ->getQuery()
        ->getResult();
}



}
