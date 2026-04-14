<?php

namespace App\Repository;

use App\Entity\Anneescolaire;
use App\Entity\Etudiant;
use App\Entity\Inscription;
use App\Entity\Inscriptionformation;
use App\Entity\Opdivers;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Opdivers>
 */
class OpdiversRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Opdivers::class);
    }

    //    /**
    //     * @return Opdivers[] Returns an array of Opdivers objects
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

    //    public function findOneBySomeField($value): ?Opdivers
    //    {
    //        return $this->createQueryBuilder('o')
    //            ->andWhere('o.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
    public function findByCrit($annee, $formation): array
    {
        return $this->createQueryBuilder('p')
            ->where('p.anneescolaire = :anneescolaire')
            ->andWhere('p.libelleop = :formation')
            ->andWhere('p.deletedAt IS NULL') // Ne prendre que les paiements non supprimés
            ->setParameter('anneescolaire', $annee)
            ->setParameter('formation', $formation)
            ->orderBy('p.identetud', 'ASC')
            ->getQuery()
            ->getResult();
    }
    public function findByPeriod($datdeb, $datfin, $ids): array
    {
        return $this->createQueryBuilder('p')
            ->where('p.dates BETWEEN :datdeb AND :datfin')
            ->andWhere('p.deletedAt IS NULL') 
            ->andWhere('p.siteiua = :ids') 
            ->setParameter('datdeb', $datdeb->format('Y-m-d'))
            ->setParameter('datfin', $datfin->format('Y-m-d'))
            ->setParameter('ids', $ids)
            ->orderBy('p.numrecu', 'ASC')
            ->getQuery()
            ->getResult();
    }
    public function findByPeriods($datdeb, $datfin, $ids): array
    {
        return $this->createQueryBuilder('p')
            ->where('p.dates BETWEEN :datdeb AND :datfin')
            ->andWhere('p.cheque = 1') 
            ->andWhere('p.deletedAt IS NULL') 
            ->andWhere('p.siteiua = :ids') 
            ->setParameter('ids', $ids)
            ->setParameter('datdeb', $datdeb->format('Y-m-d'))
            ->setParameter('datfin', $datfin->format('Y-m-d'))
            ->orderBy('p.numrecu', 'ASC')
            ->getQuery()
            ->getResult();
    }
    public function findByPeriodtoge($datdeb, $datfin,$libelle,$ids): array
    {
        return $this->createQueryBuilder('p')
            ->where('p.dates BETWEEN :datdeb AND :datfin')
            ->andWhere('p.libelleop =:libelle') 
            ->andWhere('p.siteiua =:ids') 
            ->andWhere('p.deletedAt IS NULL') 
            ->setParameter('ids', $ids)
            ->setParameter('libelle', $libelle)
            ->setParameter('datdeb', $datdeb->format('Y-m-d'))
            ->setParameter('datfin', $datfin->format('Y-m-d'))
            ->orderBy('p.numrecu', 'ASC')
            ->getQuery()
            ->getResult();
    }
    public function findByYeahAndPeriod($annee, $datdeb, $datfin,$ids): array
    {
        return $this->createQueryBuilder('p')
            ->where(' p.dates BETWEEN :datdeb AND :datfin')
            ->andWhere('p.anneescolaire = :annee') 
            ->andWhere('p.deletedAt IS NULL') 
            ->andWhere('p.libelleop = :libelleop')
            ->andWhere('p.siteiua = :ids')
            ->setParameter('libelleop', 'concours ena')
            ->setParameter('ids', $ids)
            ->setParameter('annee', $annee)
            ->setParameter('datdeb', $datdeb->format('Y-m-d'))
            ->setParameter('datfin', $datfin->format('Y-m-d'))
            ->orderBy('p.identetud', 'ASC')
            ->getQuery()
            ->getResult();
    }
    public function findbyabonnecar($annee, $modalite, $ids): array
    {
        return $this->createQueryBuilder('o') 
        ->join(Inscriptionformation::class,'i', 'WITH', 'o.anneescolaire = i.anneescolaire AND o.matetud = i.matetud')
        ->join(Etudiant::class,'e', 'WITH', 'o.matetud = e.matetud')
        ->join(Anneescolaire::class,'a', 'WITH', 'o.anneescolaire = a.libelleannee')
        ->join(Inscription::class,'ins', 'WITH', 'o.matetud = ins.matetud AND a.id = ins.anneescolaires')
        ->join('ins.niveaus', 'n')  
        ->join('ins.filieres', 'f') 
        ->select('
            sum(o.montantverse) AS totalpaye,
            o.matetud AS matricule,
            o.identetud AS identite,    
            n.libelleniveau AS niveau,
            f.libellefiliere AS filiere,
            e.contactetudiant AS contact,
            i.montant AS montant,
            i.solde AS solde,
            i.dateinscription AS dates
                ')
        ->where('o.anneescolaire = :annee')
        ->andWhere('o.libelleop = :modalite') 
        ->andWhere('o.siteiua = :ids') 
        ->andWhere('o.deletedAt IS NULL')
        ->setParameter('ids', $ids)
        ->setParameter('annee', $annee)
        ->setParameter('modalite', $modalite)
        ->groupBy('ins.niveaus, ins.filieres, e.contactetudiant, i.montant, i.dateinscription')            
        ->orderBy('o.identetud', 'ASC')
        ->getQuery()
        ->getResult();
    }
}
