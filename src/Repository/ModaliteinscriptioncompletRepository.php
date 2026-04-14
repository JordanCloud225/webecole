<?php

namespace App\Repository;

use App\Entity\Modaliteinscriptioncomplet;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Modaliteinscriptioncomplet>
 */
class ModaliteinscriptioncompletRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Modaliteinscriptioncomplet::class);
    }

    //    /**
    //     * @return Modaliteinscriptioncomplet[] Returns an array of Modaliteinscriptioncomplet objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('m')
    //            ->andWhere('m.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('m.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //             ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Modaliteinscriptioncomplet
    //    {
    //        return $this->createQueryBuilder('m')
    //            ->andWhere('m.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
