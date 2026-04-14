<?php

namespace App\Repository;

use App\Entity\Anneescolaire;
use App\Entity\Inscription;
use App\Entity\Paiement;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Paiement>
 */
class PaiementRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Paiement::class);
    }
    public function getListePaiement(array $criteria, $orderBy = null, $limit = null, $offset = null): array
    {
        $qb = $this->createQueryBuilder('p');
        $qb->where('p.deletedAt is NULL');

        if (array_key_exists('search', $criteria)) {
            $qb->andWhere($qb->expr()->like('p.matetud', ':search'))
                ->setParameter('search', '%' . $criteria['search'] . '%');
            unset($criteria['search']);
        }
        $qb->orderBy('p.id', $orderBy);

        if (null !== $limit) {
            $qb->setMaxResults($limit);
        }

        if (null !== $offset) {
            $qb->setFirstResult($offset);
        }

        $result = $qb->getQuery()->getResult();

        return $result;
    }
    //    /**
    //     * @return Paiement[] Returns an array of Paiement objects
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

    //    public function findOneBySomeField($value): ?Paiement
    //    {
    //        return $this->createQueryBuilder('p')
    //            ->andWhere('p.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
    public function findByBilanArriere($annee,$datdeb, $datfin,$ids): array
    {
        return $this->createQueryBuilder('p')
            ->join(Inscription::class, 'i')
            ->addSelect('
            i.nometud AS nom,
            i.prenometud AS prenom
            ')
            ->join('i.anneescolaires', 'a', 'WITH', 'a.libelleannee = p.codeanneescolaire')
            ->where('p.datepaiement BETWEEN :datdeb AND :datfin')
            ->andWhere('p.codeanneescolaire = :annee') 
            ->andWhere('i.siteiua = :ids') 
            ->andWhere('p.deletedAt IS NULL') 
            ->andWhere('p.reajust = 0')
            ->andWhere('i.enattente = 1')
            ->setParameter('datdeb',$datdeb->format('Y-m-d'))
            ->setParameter('datfin',$datfin->format('Y-m-d'))
            ->setParameter('annee',$annee)
            ->setParameter('ids',$ids)
            ->orderBy('p.coderecu', 'ASC')
            ->getQuery()
            ->getResult();
    }
    public function findByPeriod($datdeb, $datfin, $ids): array
    {
        return $this->createQueryBuilder('p')
            ->where('p.datepaiement BETWEEN :datdeb AND :datfin')
            ->andWhere('p.siteiua = :ids')
            ->andWhere('p.reportint = 0')
            ->andWhere('p.deletedAt IS NULL') 
            ->setParameter('datdeb', $datdeb->format('Y-m-d'))
            ->setParameter('datfin', $datfin->format('Y-m-d'))
            ->setParameter('ids', $ids)
            ->orderBy('p.coderecu', 'ASC')
            ->getQuery()
            ->getResult();
    }
    public function findByPeriodSimple($datdeb, $datfin, $ids): array
    {
        return $this->createQueryBuilder('p')
            ->join(Inscription::class,'i', 'WITH', 'i.matetud = p.matetud')
            ->join(Anneescolaire::class,'a', 'WITH', 'a.id = i.anneescolaires AND a.libelleannee = p.codeanneescolaire', )
            ->where('p.datepaiement BETWEEN :datdeb AND :datfin')
            ->andWhere('p.siteiua = :ids') 
            ->andWhere('i.enattente = 1') 
            ->andWhere('p.deletedAt IS NULL') 
            ->setParameter('datdeb', $datdeb->format('Y-m-d'))
            ->setParameter('datfin', $datfin->format('Y-m-d'))
            ->setParameter('ids', $ids)
            ->orderBy('p.matetud', 'ASC')
            ->getQuery()
            ->getResult();
    }
    public function findForBrouillardRecette($datdeb, $datfin, $ids): array
    {
        return $this->createQueryBuilder('p')
            ->where('p.datepaiement BETWEEN :datdeb AND :datfin')
            ->andWhere('p.deletedAt IS NULL')
            ->andWhere('p.reajust = 0')
            ->andWhere('p.reportint = 0')
            ->andWhere('p.siteiua = :ids')
            ->setParameter('datdeb', $datdeb->format('Y-m-d'))
            ->setParameter('datfin', $datfin->format('Y-m-d'))
            ->setParameter('ids', $ids)
            ->orderBy('p.datepaiement', 'ASC')
            ->getQuery()
            ->getResult();
    }
    public function findForBilanReajust($datdeb, $datfin, $ids): array
    {
        return $this->createQueryBuilder('p')
            ->where('p.datepaiement BETWEEN :datdeb AND :datfin')
            ->andWhere('p.deletedAt IS NULL')
            ->andWhere('p.reajust = 1')
            ->andWhere('p.siteiua = :ids')
            ->setParameter('datdeb', $datdeb->format('Y-m-d'))
            ->setParameter('datfin', $datfin->format('Y-m-d'))
            ->setParameter('ids', $ids)
            ->orderBy('p.coderecu', 'ASC')
            ->getQuery()
            ->getResult();
    }
    public function findByBilanImpotdetails($datdeb,$datfin,$ids): array
    {
        return $this->createQueryBuilder('p')
            ->join(Inscription::class, 'i')
            ->join('i.anneescolaires', 'a', 'WITH', 'a.libelleannee = p.codeanneescolaire AND i.matetud = p.matetud')
            ->where('p.datepaiement BETWEEN :datdeb AND :datfin')
            ->addSelect(' i.nometud AS nom, i.prenometud AS prenom ')
            ->andWhere('p.deletedAt IS NULL')
            ->andWhere('p.reajust = 0')
            ->andWhere('p.siteiua = :ids')
            ->setParameter('datdeb', $datdeb->format('Y-m-d'))
            ->setParameter('datfin', $datfin->format('Y-m-d'))
            ->setParameter('ids', $ids)
            ->orderBy('p.coderecu', 'ASC')
            ->getQuery()
            ->getResult();
    }
    public function findByEcheanceSolde($annee,$classe,$ids): array
    {
        return $this->createQueryBuilder('p') 
        ->innerJoin(Anneescolaire::class, 'a', 'WITH', 'a.libelleannee = p.codeanneescolaire') 
        ->innerJoin(Inscription::class, 'i', 'WITH', 'i.anneescolaires = a.id') 
        ->where('p.codeanneescolaire = :annee')       
        ->andWhere('i.codclass = :classe')            
        ->andWhere('i.siteiua = :ids')             
        ->andWhere('i.enattente = 1')             
        ->andWhere('i.desister = 0')         
        ->andWhere('p.deletedAt IS NULL')       
        ->andWhere('p.reajust = 0')          
        ->setParameter('ids', $ids)         
        ->setParameter('annee', $annee)         
        ->setParameter('classe', $classe)          
        ->orderBy('i.nometud', 'ASC')             
        ->getQuery()
        ->getResult();
    }
    public function findByrecettecomptcheq($datdeb,$datfin,$ids): array
    {
        return $this->createQueryBuilder('p') // 'p' est pour 'inscriptions'
        ->innerJoin(Anneescolaire::class, 'a', 'WITH', 'a.libelleannee = p.codeanneescolaire') // Jointure avec 'paiements'
        ->innerJoin(Inscription::class, 'i', 'WITH', 'i.anneescolaires = a.id') // Jointure avec 'paiements'
        ->where('p.datepaiement BETWEEN :datdeb AND :datfin')
        ->andWhere('p.deletedAt IS NULL')         
        ->andWhere('p.reajust = 0')            
        ->andWhere('p.reportint = 0')              
        ->andWhere('p.cheque = 1')              
        ->andWhere('p.siteiua = :ids')              
        ->setParameter('ids', $ids)          
        ->setParameter('datdeb', $datdeb->format('Y-m-d'))          
        ->setParameter('datfin', $datfin->format('Y-m-d'))          
        ->orderBy('p.coderecu', 'ASC')              
        ->getQuery()
        ->getResult();
    }
    public function findByOperatPostCompt($datdeb,$datfin,$ids): array
    {
        return $this->createQueryBuilder('p') // 'p' est pour 'inscriptions'
        ->innerJoin(Anneescolaire::class, 'a', 'WITH', 'a.libelleannee = p.codeanneescolaire') // Jointure avec 'paiements'
        ->innerJoin(Inscription::class, 'i', 'WITH', 'i.anneescolaires = a.id') // Jointure avec 'paiements'
        ->where('p.datepaiement BETWEEN :datdeb AND :datfin')
        ->andWhere('p.deletedAt IS NULL')         
        ->andWhere('i.enattente = 1')            
        ->andWhere('p.reajust = 0')            
        ->andWhere('p.reportint = 0')            
        ->andWhere('p.operateur = :comptable')            
        ->andWhere('p.autres = 1')              
        ->andWhere('p.siteiua = :ids')              
        ->setParameter('comptable', 'COMPTABLE')          
        ->setParameter('ids', $ids)          
        ->setParameter('datdeb', $datdeb->format('Y-m-d'))          
        ->setParameter('datfin', $datfin->format('Y-m-d'))          
        ->orderBy('p.coderecu', 'ASC')              
        ->addOrderBy('p.matetud', 'ASC')              
        ->getQuery()
        ->getResult();
    }
    public function findByrecettecaisse($datdeb,$datfin,$ids): array
    {
        return $this->createQueryBuilder('p')
        ->innerJoin(Anneescolaire::class, 'a', 'WITH', 'a.libelleannee = p.codeanneescolaire') // Jointure avec 'paiements'
        ->innerJoin(Inscription::class, 'i', 'WITH', 'i.anneescolaires = a.id') // Jointure avec 'paiements'
        ->where('p.datepaiement BETWEEN :datdeb AND :datfin')
        ->andWhere('p.deletedAt IS NULL')         
        ->andWhere('i.enattente = 1')            
        ->andWhere('p.reajust = 0')            
        ->andWhere('p.reportint = 0')              
        ->andWhere('p.siteiua = :ids')              
        ->setParameter('ids', $ids)          
        ->setParameter('datdeb', $datdeb->format('Y-m-d'))          
        ->setParameter('datfin', $datfin->format('Y-m-d'))          
        ->orderBy('p.coderecu', 'ASC')              
        ->getQuery()
        ->getResult();
    }
    public function findBySuiviIndividuel($annee,$matetud,$ids): array
    {
        return $this->createQueryBuilder('p') 
        ->innerJoin(Anneescolaire::class, 'a', 'WITH', 'a.libelleannee = p.codeanneescolaire') // Jointure avec 'paiements'
        ->innerJoin(Inscription::class, 'i', 'WITH', 'i.anneescolaires = a.id') // Jointure avec 'paiements'
        ->Where('p.codeanneescolaire = :annee')         
        ->andWhere('p.matetud = :matetud')         
        ->andWhere('p.siteiua = :ids')         
        ->andWhere('p.deletedAt IS NULL')         
        ->andWhere('p.reajust = 0')            
        ->andWhere('i.enattente = 1')              
        ->andWhere('i.desister = 0')              
        ->setParameter('ids', $ids)          
        ->setParameter('annee', $annee)          
        ->setParameter('matetud', $matetud)          
        ->orderBy('p.datepaiement', 'ASC')              
        ->addOrderBy('p.matetud', 'ASC')      
        ->getQuery()
        ->getResult();
    }
    public function findBySuiviChronologique($matetud,$ids): array
    {
        return $this->createQueryBuilder('p') 
        ->Select('
                p.datepaiement AS dates,
                p.montantverse AS totalpaye,
                i.nometud AS nometud,
                i.prenometud AS prenometud,
                i.montant AS montant,
                p.matetud AS matricule,
                p.coderecu AS coderecu,
                i.solde AS solde 
                ')
        ->innerJoin(Inscription::class, 'i', 'WITH', 'i.matetud = p.matetud') 
        ->andWhere('p.matetud = :matetud')         
        ->andWhere('p.deletedAt IS NULL')         
        ->andWhere('p.reajust = 0')            
        ->andWhere('i.enattente = 1')              
        ->andWhere('i.desister = 0')              
        ->andWhere('i.siteiua = :ids')              
        ->setParameter('ids', $ids)          
        ->setParameter('matetud', $matetud)          
        ->orderBy('p.datepaiement', 'ASC')              
        ->addOrderBy('p.matetud', 'ASC')      
        ->groupBy('p.datepaiement')       
        ->getQuery()
        ->getResult();
    }
    public function findbyfirstyear($matetud,$ids)
    {
        return $this->createQueryBuilder('p')
        ->select(' p.codeanneescolaire AS annee ')
        ->where('p.matetud = :matetud')
        ->andWhere('p.siteiua = :ids')
        ->setParameter('matetud', $matetud)
        ->setParameter('ids', $ids)
        ->orderBy('p.codeanneescolaire', 'ASC') 
        ->setMaxResults(1) 
        ->getQuery()
        ->getOneOrNullResult(); 
        }
    public function findBySuiviPeriodique($annee,$datdeb,$datfin,$ids): array
    {
        return $this->createQueryBuilder('p') // 'p' est pour 'inscriptions'
        ->innerJoin(Anneescolaire::class, 'a', 'WITH', 'a.libelleannee = p.codeanneescolaire') // Jointure avec 'paiements'
        ->innerJoin(Inscription::class, 'i', 'WITH', 'i.anneescolaires = a.id') // Jointure avec 'paiements'
        ->where('p.datepaiement BETWEEN :datdeb AND :datfin')
        ->andWhere('p.codeanneescolaire = :annee')         
        ->andWhere('p.deletedAt IS NULL')         
        ->andWhere('p.reajust = 0')       
        ->andWhere('i.enattente = 1')                   
        ->andWhere('i.desister = 0')              
        ->andWhere('i.siteiua = :ids')              
        ->setParameter('ids', $ids)          
        ->setParameter('annee', $annee)          
        ->setParameter('datdeb', $datdeb)          
        ->setParameter('datfin', $datfin)          
        ->orderBy('p.datepaiement', 'ASC')              
        ->addOrderBy('p.matetud', 'ASC')              
        ->getQuery()
        ->getResult();
    }
    public function findbyetatreport($annee,$ids): array
    {
        return $this->createQueryBuilder('p')
        ->andWhere('p.codeanneescolaire = :annee')         
        ->andWhere('p.siteiua = :ids')         
        ->andWhere('p.deletedAt IS NULL')         
        ->andWhere('p.reportint = 1')                   
        ->setParameter('ids', $ids)          
        ->setParameter('annee', $annee)          
        ->orderBy('p.identetud', 'ASC')              
        ->addOrderBy('p.matetud', 'ASC')              
        ->getQuery()
        ->getResult();
    }
    public function findBysoldeedition($annee,$matetud,$ids): array
    {
        return $this->createQueryBuilder('p') // 'p' est pour 'inscriptions'
        ->innerJoin(Anneescolaire::class, 'a', 'WITH', 'a.libelleannee = p.codeanneescolaire') // Jointure avec 'paiements'
        ->innerJoin(Inscription::class, 'i', 'WITH', 'i.anneescolaires = a.id') // Jointure avec 'paiements'
        ->Select('
                    p.datepaiement AS dates,
                    p.montantverse AS totalpaye,
                    i.nometud AS nometud,
                    i.prenometud AS prenometud,
                    i.montant AS montant,
                    p.matetud AS matricule,
                    p.coderecu AS coderecu,
                    i.solde AS solde 
                ')
        ->where('p.matetud = :matetud')
        ->andWhere('p.codeanneescolaire = :annee')         
        ->andWhere('p.deletedAt IS NULL')         
        ->andWhere('p.reajust = 0')       
        ->andWhere('i.enattente = 1')                   
        ->andWhere('i.desister = 0')              
        ->andWhere('i.siteiua = :ids')              
        ->setParameter('ids', $ids)          
        ->setParameter('annee', $annee)          
        ->setParameter('matetud', $matetud)          
        ->orderBy('p.matetud', 'ASC')              
        ->getQuery()
        ->getResult();
    }
}
