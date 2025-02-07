<?php

namespace App\Service;

use App\Entity\Staff;
use App\Entity\Calendar;
use Doctrine\ORM\EntityManagerInterface;

class StaffAssignmentValidator
{
    private $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    public function hasConflict(Staff $staff, Calendar $calendar): bool
    {
        $conflictingEvents = $this->entityManager->getRepository(Calendar::class)
            ->createQueryBuilder('c')
            ->innerJoin('c.staffs', 's')
            ->where('s.id = :staffId')
            ->andWhere('(c.start < :end AND c.end > :start)')
            ->setParameter('staffId', $staff->getId())
            ->setParameter('start', $calendar->getStart())
            ->setParameter('end', $calendar->getEnd())
            ->getQuery()
            ->getResult();

        return count($conflictingEvents) > 0;
    }
}
