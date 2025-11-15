<?php

namespace App\Repository;

use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Security\Core\Exception\UnsupportedUserException;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\PasswordUpgraderInterface;
use Doctrine\ORM\Query\Expr\Join; // Importation correcte de la classe Join

/**
 * @extends ServiceEntityRepository<User>
 *
 * @method User|null find($id, $lockMode = null, $lockVersion = null)
 * @method User|null findOneBy(array $criteria, array $orderBy = null)
 * @method User[]    findAll()
 * @method User[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class UserRepository extends ServiceEntityRepository implements PasswordUpgraderInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, User::class);
    }

    public function save(User $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(User $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    /**
     * Used to upgrade (rehash) the user's password automatically over time.
     */
    public function upgradePassword(PasswordAuthenticatedUserInterface $user, string $newHashedPassword): void
    {
        if (!$user instanceof User) {
            throw new UnsupportedUserException(sprintf('Instances of "%s" are not supported.', \get_class($user)));
        }

        $user->setPassword($newHashedPassword);

        $this->save($user, true);
    }

 /**
     * @return User[] Returns an array of User objects
     */
    public function getAll()
    {
    
        return $this->createQueryBuilder('s')
          ->orderBy("s.id", "desc")
          ->getQuery()
          ->getResult()
       ;
    }

//recuperer les quantité commandées, nom et quantité
// pour un user donné
public function getPurchaseUser($userId)
{

    return $this->createQueryBuilder('u')
       //->select('pi.purchase.id, user.fullName, pi.quantity')
      
        ->join('u.purchases', 'pu') // jointure entre user et purchase
        ->join('pu.purchaseItems', 'pui') // jointure entre purchase et purchaseItzm
        ->join('pui.activity', 'a') // jointure entre PurchaseItem et Activity
        ->select('pu.status, pui.activityName,pui.quantity,pui.total, a.id as activityId,pu.id as purchaseId,
         pui.activityStart,pui.activityEnd, pui.activityPrice, pui.id as purchaseItemId, u.id as userId')
        ->andWhere('u.id = :userId')
        ->setParameter('userId', $userId)
        ->getQuery()
        ->getResult();

}

//recuperer les quantité commandées, nom et quantité
// pour un user donné
public function getPurchaseUserStatus($userId)
{

    return $this->createQueryBuilder('u')
       //->select('pi.purchase.id, user.fullName, pi.quantity')
      
        ->join('u.purchases', 'pu') // jointure entre user et purchase
        ->join('pu.purchaseItems', 'pui') // jointure entre purchase et purchaseItzm
       // ->join('pui.payments', 'puip') // jointure entre purchaseitem et payment
        ->select('pu.status, pu.id')
        ->andWhere('u.id = :userId')
        ->setParameter('userId', $userId)
        ->getQuery()
        ->getResult();

}


//recuperer les quantité commandées, nom et quantité
// pour un user donné
public function getPurchaseItemId($userId)
{

    return $this->createQueryBuilder('u')
       //->select('pi.purchase.id, user.fullName, pi.quantity')
      
        ->join('u.purchases', 'pu') // jointure entre user et purchase
        ->join('pu.purchaseItems', 'pui') // jointure entre purchase et purchaseItzm
       // ->join('pui.payments', 'puip') // jointure entre purchaseitem et payment
        ->select('pui.id')
        ->andWhere('u.id = :userId')
        ->setParameter('userId', $userId)
        ->getQuery()
        ->getResult();

}


//recuperer les quantité commandées, nom et quantité
// pour un calendrier donné
public function getPurchaseUserQuantity($userId)
{

    return $this->createQueryBuilder('u')
       //->select('pi.purchase.id, user.fullName, pi.quantity')
      
        ->join('u.purchases', 'pu') // jointure entre user et purchase
        ->join('pu.purchaseItems', 'pui') // jointure entre purchase et purchaseItzm
       // ->join('pui.payments', 'puip') // jointure entre purchaseitem et payment
        ->select('pui.quantity')
        ->andWhere('u.id = :userId')
        ->setParameter('userId', $userId)
        ->getQuery()
        ->getResult();

}


//recuperer les quantité commandées, nom et quantité
// pour un calendrier donné
public function getPaymentUser($userId)
{
    return $this->createQueryBuilder('u')
    ->join('u.purchases', 'pu')
    ->join('pu.purchaseItems', 'pui')
    ->join('pui.payments', 'puip')
    ->join('puip.TypeOfPayments', 'puipp')
    ->andWhere('u.id = :userId')
    ->setParameter('userId', $userId)
    ->select('puip.value, puip.created, pui.quantity, puipp.title')
    ->getQuery()
    ->getResult();
}

//recuperer les quantité commandées, nom et quantité
// pour un calendrier donné
public function getPaymentUserIds($userIds)
{

    return $this->createQueryBuilder('u')
       //->select('pi.purchase.id, user.fullName, pi.quantity')
      
        ->join('u.purchases', 'pu') // jointure entre user et purchase
        ->join('pu.purchaseItems', 'pui') // jointure entre purchase et purchaseItzm
        ->join('pui.payments', 'puip') // jointure entre purchaseitem et payment
       // ->join('puip.TypeOfPayments', 'puipp') // jointure entre purchaseitem et payment
        ->select('pui.id as purchaseItemId, pu.id as purchaseId, puip.value, puip.created,  u.id as userId,pui.total as totalpaye')
        ->andWhere('u.id IN (:userIds)')
        ->setParameter('userIds', $userIds)
        ->getQuery()
        ->getResult();

}

//recuperer les quantité commandées, nom et quantité
// pour un calendrier donné
public function getPaymentToPayUserIds($userIds)
{

    return $this->createQueryBuilder('u')
       //->select('pi.purchase.id, user.fullName, pi.quantity')
      
        ->join('u.purchases', 'pu') // jointure entre user et purchase
        ->join('pu.purchaseItems', 'pui') // jointure entre purchase et purchaseItzm
       // ->join('pui.payments', 'puip') // jointure entre purchaseitem et payment
       // ->join('puip.TypeOfPayments', 'puipp') // jointure entre purchaseitem et payment
        ->select('pui.id as purchaseItemId, pu.id as purchaseId, u.id as userId,pui.total as totalapayer')
        ->andWhere('u.id IN (:userIds)')
        ->setParameter('userIds', $userIds)
        ->getQuery()
        ->getResult();

}










//recuperer fullName chaine de caractere
public function getFullName($userId)
{
    $result = $this->createQueryBuilder('u')
        ->select('u.fullName')
        ->andWhere('u.id = :userId')
        ->setParameter('userId', $userId)
        ->getQuery()
        ->getSingleResult();

    return $result['fullName'] ?? null;
}



public function getEmail($userId)
{
    $result = $this->createQueryBuilder('u')
        ->select('u.email')
        ->andWhere('u.id = :userId')
        ->setParameter('userId', $userId)
        ->getQuery()
        ->getSingleResult();

    return $result['email'] ?? null;
}



    /**
     *  @return User[] Returns an array of User objects
     */
    public function getByEmail($email){
        return $this->createQueryBuilder('s')
            ->where('s.email = :email' )
          ->setParameter('email', $email)
            ->getQuery()
            ->getResult()
            ;

    }

    /**
     * Recherche des utilisateurs par une saisie partielle de leur adresse e-mail.
     *
     * @param string $searchItem La saisie partielle de l'e-mail de l'utilisateur.
     * @return User[] Retourne un tableau d'objets User.
     */
    public function searchByPartialEmail($searchItem)
    {
        // Crée une requête pour récupérer les utilisateurs
        return $this->createQueryBuilder('u')
             // Ajoute une condition pour rechercher les e-mails 
             //correspondant partiellement à la saisie
            ->where('LOWER(u.email) LIKE :searchItem')
            /*  Associe la valeur de la saisie à la clause WHERE, 
            en l'entourant de `%` pour rechercher des correspondances partielles*/
            ->setParameter('searchItem', '%' . strtolower($searchItem) . '%')
            // Exécute la requête 
            ->getQuery()
           // retourne les résultats
            ->getResult();
    }





    /**
     *  @return User[] Returns an array of User objects
     */
    public function getByName($fullName){
        return $this->createQueryBuilder('s')
            ->where('s.fullName = :fullName' )
          ->setParameter('fullName', $fullName)
            ->getQuery()
            ->getResult()
            ;

    }

    /**
 * @param string $searchItemName La saisie partielle du nom de l'utilisateur
 * @return User[] Returns an array of User objects
 */
public function searchByPartialName($searchItemName)
{
    return $this->createQueryBuilder('u')
        ->where('LOWER(u.fullName) LIKE :searchItemName')
        ->setParameter('searchItemName', '%' . strtolower($searchItemName) . '%')
        ->getQuery()
        ->getResult();
}


 /**
     * Recherche des utilisateurs par numéro de téléphone partiel
     *
     * @param string $phonePart Le numéro de téléphone partiel à rechercher
     * @return User[] Retourne un tableau d'objets User correspondant à la recherche
     */
    public function searchByPartialPhone($phonePart)
    {
        return $this->createQueryBuilder('u')
            ->where('u.phone LIKE :phonePart')
            ->setParameter('phonePart', '%' . $phonePart . '%')
            ->getQuery()
            ->getResult();
    }

    public function findByActivityAndUserTotalPayments(int $activityId, array $userIds)
{
    return $this->createQueryBuilder('u')
        ->join('u.purchases', 'pu')  // Lien entre User et Purchase
        ->join('pu.purchaseItems', 'pi') // Lien entre Purchase et PurchaseItem
        ->join('pi.payments', 'p') // Lien entre PurchaseItem et Payment
        ->join('pi.activity', 'a') // Lien entre PurchaseItem et Activity
        ->select('u.id as userId, SUM(p.value) as total')
        ->where('a.id = :activityId') // Filtrer sur Activity ID
        ->andWhere('u.id IN (:userIds)') // Filtrer sur les users
        ->setParameter('activityId', $activityId)
        ->setParameter('userIds', $userIds)
        ->groupBy('u.id')
        ->getQuery()
        ->getResult();
}


    // Méthode pour récupérer les paiements d'un utilisateur et d'une activité
 // Méthode pour récupérer les paiements d'un utilisateur et d'une activité
 public function findPaymentsByUserAndActivity($userId, $activityId)
 {
     $qb = $this->createQueryBuilder('u')  // 'u' est l'alias pour User
         ->innerJoin('u.purchases', 'p')  // Jointure avec l'entité Purchase via l'association purchases
         ->innerJoin('p.purchaseItems', 'pi')  // Jointure avec l'entité PurchaseItem
         ->innerJoin('pi.activity', 'a')  // Jointure avec l'entité Activity
         ->where('u.id = :userId')  // Filtrer par ID d'utilisateur
         ->andWhere('a.id = :activityId')  // Filtrer par ID d'activité
         ->andWhere('p.status = :status')  // Filtrer par statut "PAID"
         ->setParameter('userId', $userId)
         ->setParameter('activityId', $activityId)
         ->setParameter('status', 'PAID')
         ->getQuery();

     return $qb->getResult();  // Retourne les résultats de la requête
 }



//    /**
//     * @return User[] Returns an array of User objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('u')
//            ->andWhere('u.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('u.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?User
//    {
//        return $this->createQueryBuilder('u')
//            ->andWhere('u.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
