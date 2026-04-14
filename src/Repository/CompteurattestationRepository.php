<?php

namespace App\Repository;

use App\Entity\Compteurattestation;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Compteurattestation>
 */
class CompteurattestationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Compteurattestation::class);
    }

    //    /**
    //     * @return Compteurattestation[] Returns an array of Compteurattestation objects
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

    //    public function findOneBySomeField($value): ?Compteurattestation
    //    {
    //        return $this->createQueryBuilder('c')
    //            ->andWhere('c.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
    public function findByPeriodfrequent($datdeb, $datfin,$annee ,$ids): array
    {
        return $this->createQueryBuilder('p')
            ->where('p.datecptatt BETWEEN :datdeb AND :datfin')
            ->andWhere('p.deletedAt IS NULL') // Ne prendre que les paiements non supprimés
            ->andWhere('p.codAnnscol = :annee')
            ->andWhere('p.siteiua = :ids')
            ->andWhere('p.compteurfrequent = 1')
            ->setParameter('annee', $annee)
            ->setParameter('ids', $ids)
            ->setParameter('datdeb', $datdeb->format('Y-m-d'))
            ->setParameter('datfin', $datfin->format('Y-m-d'))
            ->orderBy('p.nometud', 'ASC')
            ->getQuery()
            ->getResult();
    }
    public function findByPeriodinscript($datdeb, $datfin,$annee ,$ids): array
    {
        return $this->createQueryBuilder('p')
            ->where('p.datecptatt BETWEEN :datdeb AND :datfin')
            ->andWhere('p.deletedAt IS NULL') // Ne prendre que les paiements non supprimés
            ->andWhere('p.codAnnscol = :annee')
            ->andWhere('p.siteiua = :ids')
            ->andWhere('p.compteurinscript = 1')
            ->setParameter('annee', $annee)
            ->setParameter('ids', $ids)
            ->setParameter('datdeb', $datdeb->format('Y-m-d'))
            ->setParameter('datfin', $datfin->format('Y-m-d'))
            ->orderBy('p.nometud', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
