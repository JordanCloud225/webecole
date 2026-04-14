<?php

namespace App\Repository;

use App\Entity\Inscriptioncar;
use App\Entity\Inscriptionformation;
use App\Entity\Opdivercar;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Opdivercar>
 */
class OpdivercarRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Opdivercar::class);
    }

//    /**
//     * @return Opdivercar[] Returns an array of Opdivercar objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('o')
//            ->andWhere('o.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('o.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Opdivercar
//    {
//        return $this->createQueryBuilder('o')
//            ->andWhere('o.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
    public function findByPeriod($datdeb, $datfin, $ids): array
    {
        return $this->createQueryBuilder('o')
        ->where('o.dates BETWEEN :datdeb AND :datfin')
        ->andWhere('o.siteiua = :ids')
        ->andWhere('o.deletedAt IS NULL')
        ->setParameter('datdeb', $datdeb->format('Y-m-d'))
        ->setParameter('datfin', $datfin->format('Y-m-d'))
        ->setParameter('ids', $ids)
        ->orderBy('o.coderecu', 'ASC')
        ->getQuery()
        ->getResult();
    }
    public function findBymonthandyear($annee, $mois, $ids): array
    {
        return $this->createQueryBuilder('o')
        ->where('o.codannscol = :annee')
        ->andWhere('o.ordmois = :mois')
        ->andWhere('o.siteiua = :ids')
        ->andWhere('o.deletedAt IS NULL')
        ->setParameter('annee', $annee)
        ->setParameter('mois', $mois)
        ->setParameter('ids', $ids)
        ->orderBy('o.coderecu', 'ASC')
        ->getQuery()
        ->getResult();
    }
    public function findbysuivicar($annee, $matetud, $ordmois, $ids): array
    {
        return $this->createQueryBuilder('o')
            ->join(Inscriptionformation::class,'i', 'WITH', 'o.matetud = i.matetud')
            ->where('o.codannscol = :annee')
            ->andWhere('o.matetud = :matetud') 
            ->andWhere('o.ordmois = :mois')
            ->andWhere('o.siteiua = :ids')
            ->andWhere('i.enattente = 1')
            ->andWhere('i.redoublant = 1')
            ->andWhere('o.deletedAt IS NULL')
            ->setParameter('annee', $annee)
            ->setParameter('matetud', $matetud)
            ->setParameter('mois', $ordmois)
            ->setParameter('ids', $ids)
            ->orderBy('o.matetud', 'ASC')
            ->getQuery()
            ->getResult();
    }
    public function findbyLigneCar($annee, $trajet, $ids): array
    {
        return $this->createQueryBuilder('o')
            ->join(Inscriptioncar::class,'i', 'WITH', 'o.matetud = i.matetud')
            ->where('o.codannscol = :annee')
            ->andWhere('o.matetud = :trajet') 
            ->andWhere('o.siteiua = :ids') 
            ->andWhere('i.enattentte = 1')
            ->andWhere('o.deletedAt IS NULL')
            ->setParameter('annee', $annee)
            ->setParameter('trajet', $trajet)
            ->setParameter('ids', $ids)
            ->orderBy('i.nometud', 'ASC')
            ->getQuery()
            ->getResult();
    }
    public function findbyParCar($annee, $ordmois, $ids): array
    {
        return $this->createQueryBuilder('o')
            ->join(Inscriptioncar::class,'i', 'WITH', 'o.matetud = i.matetud')
            ->where('o.codannscol = :annee')
            ->andWhere('o.ordmois = :ordmois') 
            ->andWhere('o.siteiua = :ids') 
            ->andWhere('i.enattentte = 1')
            ->andWhere('o.deletedAt IS NULL')
            ->setParameter('annee', $annee)
            ->setParameter('ordmois', $ordmois)
            ->setParameter('ids', $ids)
            ->orderBy('i.nometud', 'ASC')
            ->getQuery()
            ->getResult();
    }
    public function findbycarannee($annee): array
    {
        return $this->createQueryBuilder('o')
            ->join(Inscriptioncar::class,'i', 'WITH', 'o.matetud = i.matetud')
            ->where('o.codannscol = :annee')
            ->andWhere('i.enattentte = 1')
            ->andWhere('o.deletedAt IS NULL')
            ->setParameter('annee', $annee)
            ->orderBy('i.nometud', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
