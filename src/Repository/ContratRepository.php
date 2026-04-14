<?php

namespace App\Repository;

use App\Entity\Contrat;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Contrat>
 */
class ContratRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Contrat::class);
    }

    //    /**
    //     * @return Contrat[] Returns an array of Contrat objects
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

       public function findbyEdition($annee, $ids): ?array
       {
           return $this->createQueryBuilder('c')
           ->select('c.typecontrat AS typecontrat, COUNT(c.id) AS nbrtypecontrat')
           ->Where('c.anneescolaire = :annee')
           ->andWhere('c.siteiua = :ids')
           ->andWhere('c.deletedAt IS NULL')
           ->setParameter('annee', $annee)
            ->setParameter('ids', $ids)
            ->groupBy('c.typecontrat')
            ->orderBy('c.typecontrat', 'ASC')
            ->getQuery()
            ->getOneOrNullResult()
           ;
       }
       public function findbyEditionPeriode($datdeb, $datfin, $ids): ?array
       {
           return $this->createQueryBuilder('c')
           ->select('c.typecontrat AS typecontrat, COUNT(c.id) AS nbrtypecontrat')
           ->Where('c.datedebut = :datdeb')
           ->Where('c.datefin = :datfin')
           ->andWhere('c.siteiua = :ids')
           ->andWhere('c.deletedAt IS NULL')
           ->setParameter('datfin', $datfin)
           ->setParameter('datdeb', $datdeb)
            ->setParameter('ids', $ids)
            ->groupBy('c.typecontrat')
            ->orderBy('c.typecontrat', 'ASC')
            ->getQuery()
            ->getOneOrNullResult()
           ;
       }
}
