<?php

namespace App\Repository;

use App\Entity\Activity;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Activity>
 *
 * @method Activity|null find($id, $lockMode = null, $lockVersion = null)
 * @method Activity|null findOneBy(array $criteria, array $orderBy = null)
 * @method Activity[]    findAll()
 * @method Activity[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class ActivityRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Activity::class);
    }
    //obtenir le stock d'une activité donneé
    public function getStockById($id)
    {
        return $this->createQueryBuilder('a')
            ->select('a.stock')
            ->andWhere('a.id = :id')
            ->setParameter('id', $id)
            ->getQuery()
            ->getSingleScalarResult();
    }

    
  /**
     * @return array|null Returns an array containting picture and price or null
     */
    public function getActivityPrice($id): ?array
    {
        $queryBuilder = $this->createQueryBuilder('c');

        $result = $queryBuilder
            ->join('c.category', 'cc') // Jointure avec l'entité Category
            ->join('cc.categorySetting', 'cs') // Jointure avec l'entité CategorySettings
            ->select('cs.price') // Sélectionner les propriétés  price
            ->where('c.id = :calendarId')
            ->setParameter('calendarId', $id)
            ->setMaxResults(1) // Assurez-vous d'obtenir une seule image
            ->getQuery()
            ->getOneOrNullResult();

        return $result;
    }


    public function findTitleByCategoryId($id)
    {
        return $this->createQueryBuilder('a')
            ->select('c.titleCategory')
            ->join('a.category', 'c')
            ->where('c.id = :id')  // Correct the placeholder here
            ->setParameter('id', $id)
            ->getQuery()
            ->getResult();
    }
    

    public function findTitleByCategoryActivityId($activityId)
    {
        return $this->createQueryBuilder('a')
            ->select('c.titleCategory')
            ->join('a.category', 'c')
            ->where('c.id = :id')  // Correct the placeholder here
            ->setParameter('id', $id)
            ->getQuery()
            ->getResult();
    }
    

    public function findTitleByActivityId($activityId)
    {
        return $this->createQueryBuilder('a')
            ->select('c.titleCategory')
            ->join('a.category', 'c')
            ->where('a.id = :activityId')  // Use the correct placeholder here
            ->setParameter('activityId', $activityId)
            ->getQuery()
            ->getResult();
    }
    




    public function findByCategory($category)
    {
        return $this->createQueryBuilder('a')
            ->join('a.calendar', 'c')
            ->join('c.category', 'cat')
            ->where('cat.titleCategory = :category')
            ->setParameter('category', $category)
            ->getQuery()
            ->getResult();
    }

   



//    /**
//     * @return Activity[] Returns an array of Activity objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('a')
//            ->andWhere('a.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('a.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Activity
//    {
//        return $this->createQueryBuilder('a')
//            ->andWhere('a.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
