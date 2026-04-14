<?php

namespace App\Repository;

use App\Entity\Anneescolaire;
use App\Entity\Inscription;
use App\Entity\Paiementsotra;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Paiementsotra>
 */
class PaiementsotraRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Paiementsotra::class);
    }

//    /**
//     * @return Paiementsotra[] Returns an array of Paiementsotra objects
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

//    public function findOneBySomeField($value): ?Paiementsotra
//    {
//        return $this->createQueryBuilder('p')
//            ->andWhere('p.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
public function findbyrecettesotra($datdeb, $datfin,$ids): array
    {
        return $this->createQueryBuilder('p')
            ->innerJoin(Anneescolaire::class, 'a', 'WITH', 'a.libelleannee = p.codannescolaire') 
            ->innerJoin(Inscription::class, 'i', 'WITH', 'a.id = i.anneescolaires') 
            ->where('p.datepaiement BETWEEN :datdeb AND :datfin')
            ->andWhere('i.enattente = 1')
            ->andWhere('i.siteiua = :ids')
            // ->andWhere('p.deletedAT IS NULL')
            ->setParameter('ids', $ids)
            ->setParameter('datdeb', $datdeb)
            ->setParameter('datfin', $datfin)
            ->orderBy('p.coderecu', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
