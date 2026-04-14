<?php

namespace App\Repository;

use App\Entity\Cumulcaissrecette;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Cumulcaissrecette>
 */
class CumulcaissrecetteRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Cumulcaissrecette::class);
    }

    //    /**
    //     * @return Cumulcaissrecette[] Returns an array of Cumulcaissrecette objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('c')
    //            ->andWhere('c.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('c.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Cumulcaissrecette
    //    {
    //        return $this->createQueryBuilder('c')
    //            ->andWhere('c.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
    
    public function findByRecapBrouillardRecette($ids): ?array
    {
        return $this->createQueryBuilder('c')
        ->select('
                c.codcompteclt as codcompteclt,
                SUM(c.mtimpot) as mtimpot,
                SUM(c.mtautresch) as mtautresch,
                SUM(c.mtvirementch) as mtvirementch,  
                SUM(c.mtchequech) as mtchequech,
                SUM(c.mtespecech) as mtespecech,
                SUM(c.montantcaisse) as montantcaisse
            ')
        ->Where('c.siteiua = :ids')
        ->andWhere('c.enattente = 1')
        ->setParameter('ids', $ids)
        ->orderBy('c.codcompteclt', 'ASC')
        ->getQuery()
        ->getResult()
        ;
    }
}
