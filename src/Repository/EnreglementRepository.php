<?php

namespace App\Repository;

use App\Entity\Enreglement;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Enreglement>
 * @method Enreglement|null find($id, $lockMode = null, $lockVersion = null)
 * @method Enreglement|null findOneBy(array $criteria, array $orderBy = null)
 * @method Enreglement[]    findAll()
 * @method Enreglement[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class EnreglementRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Enreglement::class);
    }

    //    /**
    //     * @return Enreglement[] Returns an array of Enreglement objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('e')
    //            ->andWhere('e.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('e.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Enreglement
    //    {
    //        return $this->createQueryBuilder('e')
    //            ->andWhere('e.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
