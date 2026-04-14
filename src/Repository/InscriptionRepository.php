<?php

namespace App\Repository;

use App\Entity\Anneescolaire;
use App\Entity\Etudiant;
use App\Entity\Inscription;
use App\Entity\Paiecumul;
use App\Entity\Paiement;
use App\Entity\Paiementsotra;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Inscription>
 */
class InscriptionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Inscription::class);
    }
    public function getListeInscription(array $criteria, $orderBy = null, $limit = null, $offset = null): array
    {
        $qb = $this->createQueryBuilder('n');
        $qb->join('App\Entity\Anneescolaire', 'a', 'n.anneescolaires = a.id');
        $qb->join('App\Entity\Filiere', 'f', 'n.filieres = f.id');
        $qb->join('App\Entity\Niveau', 'i', 'n.niveaus = i.id');
        //        $qb->join('App\Entity\Etablissement','b','n.etablissements = b.id');
        $qb->where('n.deletedAt is NULL');

        if (array_key_exists('search', $criteria)) {
            $qb->andWhere($qb->expr()->like('n.matetud', ':search'))
                ->setParameter('search', '%' . $criteria['search'] . '%');
            unset($criteria['search']);
        }
        $qb->orderBy('n.id', $orderBy);

        if (null !== $limit) {
            $qb->setMaxResults($limit);
        }

        if (null !== $offset) {
            $qb->setFirstResult($offset);
        }

        $result = $qb->getQuery()->getResult();

        return $result;
    }
    public function findbyanneebac($annee, $niveau, $ids): array
    {
        return $this->createQueryBuilder('i')
        ->join(Etudiant::class,'e', 'WITH', 'i.matetud = e.matetud')
        ->join('i.filieres', 'f')
        ->select ('
                e.matetud AS matricule,
                e.nometud AS nom,
                e.prenometud AS prenom,
                i.codclass AS classe,
                e.contactetudiant AS contact,
                e.anneeobtbac AS anneebac,
                e.ecoleprove AS ecoleprove,
                e.villebac AS villebac,
                f.codefiliere AS filiere
        ')
        ->where('i.anneescolaires = :annee')
        ->andWhere('i.niveaus = :niveau')
        ->andWhere('i.siteiua = :ids')
        ->andWhere('i.enattente = 1')
        ->andWhere('i.desister = 0')
        ->andWhere('i.deletedAt IS NULL')
        ->setParameter('ids', $ids)
        ->setParameter('annee', $annee)
        ->setParameter('niveau', $niveau)
        ->orderBy('i.nometud', 'ASC')
        ->getQuery()
        ->getResult();
    }
    public function findByPeriod($datdeb, $datfin, $ids): array
    {
        return $this->createQueryBuilder('i')
            ->where('i.dateinscription BETWEEN :datdeb AND :datfin')
            ->andWhere('i.enattente = 1')
            ->andWhere('i.desister = 0')
            ->andWhere('i.siteiua = :ids')
            ->andWhere('i.deletedAt IS NULL')
            ->setParameter('datdeb', $datdeb->format('Y-m-d'))
            ->setParameter('datfin', $datfin->format('Y-m-d'))
            ->setParameter('ids', $ids)
            ->orderBy('i.dateinscription', 'ASC')
            ->getQuery()
            ->getResult();
    }
    public function findByPeriodForCompteurTier($datdeb, $datfin,$ids): array
    {
        return $this->createQueryBuilder('i')
        ->where('i.dateinscription BETWEEN :datdeb AND :datfin')
        ->andWhere('i.siteiua = :ids')
        ->andWhere('i.deletedAt IS NULL')
        ->setParameter('datdeb', $datdeb->format('Y-m-d'))
        ->setParameter('datfin', $datfin->format('Y-m-d'))
        ->setParameter('ids', $ids)
        ->orderBy('i.dateinscription', 'ASC')
        ->getQuery()
        ->getResult();
    }
    public function findByAnneeFormation($annee,$ids): array
    {
        return $this->createQueryBuilder('p')
            ->where('p.anneescolaires = :annee')
            ->andwhere('p.enattente = 1')
            ->andwhere('p.desister = 0')
            ->andWhere('p.deletedAt IS NULL')
            ->andwhere('p.siteiua = :ids')
            ->andWhere('(p.formationcontinuesoir = 1 OR p.formatcontligne = 1)')
            ->setParameter('ids', $ids)
            ->setParameter('annee', $annee)
            ->orderBy('p.nometud', 'ASC')
            ->getQuery()
            ->getResult();
    }
    public function findByNiveauFormation($annee, $niveau,$ids): array
    {
        return $this->createQueryBuilder('p')
            ->where('p.anneescolaires = :annee')
            ->andwhere('p.niveaus = :niveau')
            ->andwhere('p.enattente = 1')
            ->andwhere('p.desister = 0')
            ->andWhere('p.deletedAt IS NULL')
            ->andwhere('p.siteiua = :ids')
            ->andWhere('(p.formationcontinuesoir = 1 OR p.formatcontligne = 1)')
            ->setParameter('ids', $ids)
            ->setParameter('annee', $annee)
            ->setParameter('niveau', $niveau)
            ->orderBy('p.nometud', 'ASC')
            ->getQuery()
            ->getResult();
    }
    public function findByClasseFormation($annee, $classe,$ids): array
    {
        return $this->createQueryBuilder('p')
            ->where('p.anneescolaires = :annee')
            ->andwhere('p.codclass = :classe')
            ->andwhere('p.enattente = 1')
            ->andwhere('p.desister = 0')
            ->andWhere('p.deletedAt IS NULL')
            ->andwhere('p.siteiua = :ids')
            ->andWhere('(p.formationcontinuesoir = 1 OR p.formatcontligne = 1)')
            ->setParameter('ids', $ids)
            ->setParameter('annee', $annee)
            ->setParameter('classe', $classe)
            ->orderBy('p.nometud', 'ASC')
            ->getQuery()
            ->getResult();
    }
    public function findByClasseNiveauFormation($annee, $classe, $niveau,$ids): array
    {
        return $this->createQueryBuilder('p')
            ->where('p.anneescolaires = :annee')
            ->andwhere('p.codclass = :classe')
            ->andwhere('p.niveaus = :niveau')
            ->andwhere('p.enattente = 1')
            ->andwhere('p.desister = 0')
            ->andWhere('p.deletedAt IS NULL')
            ->andwhere('p.siteiua = :ids')
            ->andWhere('(p.formationcontinuesoir = 1 OR p.formatcontligne = 1)')
            ->setParameter('ids', $ids)
            ->setParameter('annee', $annee)
            ->setParameter('classe', $classe)
            ->setParameter('niveau', $niveau)
            ->orderBy('p.nometud', 'ASC')
            ->getQuery()
            ->getResult();
    }
    public function findByAnneeAffecte($annee,$ids): array
    {
        return $this->createQueryBuilder('p')
            ->where('p.anneescolaires = :annee')
            ->andwhere('p.enattente = 1')
            ->andwhere('p.oriente = 1')
            ->andwhere('p.desister = 0')
            ->andWhere('p.deletedAt IS NULL')
            ->andwhere('p.siteiua = :ids')
            ->setParameter('ids', $ids)
            ->setParameter('annee', $annee)
            ->orderBy('p.nometud', 'ASC')
            ->getQuery()
            ->getResult();
    }
    public function findByAnneeNonAffecte($annee,$ids): array
    {
        return $this->createQueryBuilder('p')
            ->where('p.anneescolaires = :annee')
            ->andwhere('p.enattente = 1')
            ->andwhere('p.oriente = 0')
            ->andwhere('p.desister = 0')
            ->andWhere('p.deletedAt IS NULL')
            ->andwhere('p.siteiua = :ids')
            ->setParameter('ids', $ids)
            ->setParameter('annee', $annee)
            ->orderBy('p.nometud', 'ASC')
            ->getQuery()
            ->getResult();
    }
    public function findByAnClassAffecte($annee,$classe,$ids): array
    {
        return $this->createQueryBuilder('p')
            ->where('p.anneescolaires = :annee')
            ->andWhere('p.codclass = :classe')
            ->andwhere('p.enattente = 1')
            ->andwhere('p.oriente = 1')
            ->andwhere('p.desister = 0')
            ->andWhere('p.deletedAt IS NULL')
            ->andwhere('p.siteiua = :ids')
            ->setParameter('annee', $annee)
            ->setParameter('ids', $ids)
            ->setParameter('classe', $classe)
            ->orderBy('p.nometud', 'ASC')
            ->getQuery()
            ->getResult();
    }
    public function findByAnClassNonAffecte($annee,$classe,$ids): array
    {
        return $this->createQueryBuilder('p')
            ->where('p.anneescolaires = :annee')
            ->andWhere('p.codclass = :classe')
            ->andwhere('p.enattente = 1')
            ->andwhere('p.oriente = 0')
            ->andwhere('p.desister = 0')
            ->andWhere('p.deletedAt IS NULL')
            ->andwhere('p.siteiua = :ids')
            ->setParameter('ids', $ids)
            ->setParameter('classe', $classe)
            ->setParameter('annee', $annee)
            ->orderBy('p.nometud', 'ASC')
            ->getQuery()
            ->getResult();
    }
    public function findByAnNivAffecte($annee,$niveau,$ids): array
    {
        return $this->createQueryBuilder('p')
            ->where('p.anneescolaires = :annee')
            ->andWhere('p.niveaus = :niveau')
            ->andwhere('p.enattente = 1')
            ->andwhere('p.oriente = 1')
            ->andwhere('p.desister = 0')
            ->andWhere('p.deletedAt IS NULL')
            ->andwhere('p.siteiua = :ids')
            ->setParameter('annee', $annee)
            ->setParameter('ids', $ids)
            ->setParameter('niveau', $niveau)
            ->orderBy('p.nometud', 'ASC')
            ->getQuery()
            ->getResult();
    }
    public function findByAnNivNonAffecte($annee,$niveau,$ids): array
    {
        return $this->createQueryBuilder('p')
            ->where('p.anneescolaires = :annee')
            ->andWhere('p.niveaus = :niveau')
            ->andwhere('p.enattente = 1')
            ->andwhere('p.oriente = 0')
            ->andwhere('p.desister = 0')
            ->andWhere('p.deletedAt IS NULL')
            ->andwhere('p.siteiua = :ids')
            ->setParameter('annee', $annee)
            ->setParameter('ids', $ids)
            ->setParameter('niveau', $niveau)
            ->orderBy('p.nometud', 'ASC')
            ->getQuery()
            ->getResult();
    }
    public function findByContactNiveau($idannee,$idniveau,$ids): array
    {
        return $this->createQueryBuilder('p')
            ->where('p.anneescolaires = :annee')
            ->andwhere('p.niveaus = :niveau')
            ->andwhere('p.enattente = 1')
            ->andwhere('p.desister = 0')
            ->andwhere('p.siteiua = :ids')
            ->andWhere('p.deletedAt IS NULL')
            ->setParameter('ids', $ids)
            ->setParameter('annee', $idannee)
            ->setParameter('niveau', $idniveau)
            ->orderBy('p.nometud', 'ASC')
            ->getQuery()
            ->getResult();
    }
    public function findBySoldeNiveau($idannee,$idniveau, $datdeb, $datfin): array
    {
        return $this->createQueryBuilder('p')
            ->where('p.anneescolaires = :annee')
            ->andwhere('p.niveaus = :niveau')
            ->andwhere('p.enattente = 1')
            ->andWhere('p.deletedAt IS NULL')
            ->andwhere('p.desister = 0')
            ->setParameter('annee', $idannee)
            ->setParameter('niveau', $idniveau)
            ->orderBy('p.nometud', 'ASC')
            ->getQuery()
            ->getResult();
    }
    public function findByEtatSoldeNiveau($idannee,$idniveau, $datdeb, $datfin,$ids): array
    {
        return $this->createQueryBuilder('i')
            ->join('i.anneescolaires', 'a')
            ->join(Paiement::class, 'p', 'WITH', 'p.codeanneescolaire = a.libelleannee')
            ->addSelect(' i.montant - i.solde AS totalpaye ')
            ->where('i.anneescolaires = :annee')
            ->andwhere('i.niveaus = :niveau')
            ->andwhere('i.siteiua = :ids')
            ->andwhere('i.dateinscription BETWEEN :datdeb AND :datfin')
            ->andwhere('i.enattente = 1')
            ->andwhere('i.desister = 0')
            ->andwhere('i.deletedAt is NULL')
            ->setParameter('ids', $ids)
            ->setParameter('annee', $idannee)
            ->setParameter('niveau', $idniveau)
            ->setParameter('datdeb', $datdeb->format('Y-m-d'))
            ->setParameter('datfin', $datfin->format('Y-m-d'))
            ->orderBy('i.nometud', 'ASC')
            ->orderBy('i.prenometud', 'ASC')
            ->getQuery()
            ->getResult();
    }
    public function findBySoldeClasseok($idannee,$classe,$ids): array
    {
        return $this->createQueryBuilder('p') // 'p' est pour 'inscriptions'
        ->innerJoin('p.anneescolaires', 'a')  // Jointure avec la table 'anneescolaires'
        ->innerJoin(Paiement::class, 'i', 'WITH', 'i.codeanneescolaire = a.libelleannee') // Jointure avec 'paiements'
        ->where('p.anneescolaires = :annee')        // Filtrer par l'année scolaire
        ->andWhere('p.codclass = :classe')             // Filtrer par classe
        ->andWhere('p.siteiua = :ids')          
        ->andWhere('p.enattente = 1')              // Filtrer par statut "en attente"
        ->andWhere('p.desister = 0')           // Vérifier que "desister" est NULL
        ->andWhere('i.deletedAt IS NULL')          // Paiements non supprimés
        ->setParameter('ids', $ids)        
        ->setParameter('annee', $idannee)          // Définir l'année scolaire
        ->setParameter('classe', $classe)          // Définir la classe
        ->orderBy('p.nometud', 'ASC')              // Trier par nom
        ->addOrderBy('p.prenometud', 'ASC')        // Trier par prénom
        ->getQuery()
        ->getResult();
    }
    public function findBySoldeClasse($idannee,$classe,$ids): array
    {
        return $this->createQueryBuilder('p') // 'p' est pour 'inscriptions'
        ->where('p.anneescolaires = :annee')        // Filtrer par l'année scolaire
        ->andWhere('p.codclass = :classe')             // Filtrer par classe
        ->andWhere('p.siteiua = :ids')          
        ->andWhere('p.enattente = 1')              // Filtrer par statut "en attente"
        ->andWhere('p.solde = 0')                  // Filtrer les soldes > 0
        ->andWhere('p.desister = 0')    
        ->andWhere('p.deletedAt IS NULL')       
        ->setParameter('ids', $ids)          
        ->setParameter('annee', $idannee)          // Définir l'année scolaire
        ->setParameter('classe', $classe)          // Définir la classe
        ->orderBy('p.nometud', 'ASC')              // Trier par nom
        ->addOrderBy('p.prenometud', 'ASC')        // Trier par prénom
        ->getQuery()
        ->getResult();
    }
    public function findByNonsoldeClasse($idannee,$classe,$ids): array
    {
        return $this->createQueryBuilder('p')
            ->where('p.anneescolaires = :annee')
            ->andwhere('p.codclass = :classe')
            ->andwhere('p.siteiua = :ids')
            ->andwhere('p.enattente = 1')
            ->andwhere('p.solde > 0')
            ->andwhere('p.desister = 0')
            ->andWhere('p.deletedAt IS NULL')
            ->setParameter('ids', $ids)
            ->setParameter('annee', $idannee)
            ->setParameter('classe', $classe)
            ->orderBy('p.nometud', 'ASC')
            ->addOrderBy('p.prenometud', 'ASC')
            ->getQuery()
            ->getResult();
    }
    public function findByFcA($annee,$ids): array
    {
        return $this->createQueryBuilder('p')
            ->where('p.anneescolaires = :annee')
            ->andwhere('p.enattente = 1')
            ->andwhere('p.siteiua = :ids')
            ->andwhere('p.desister = 0')
            ->andWhere('p.deletedAt IS NULL')
            ->andWhere('(p.formationcontinuesoir = 1 OR p.formatcontligne = 1)')
            ->setParameter('ids', $ids)
            ->setParameter('annee', $annee)
            ->orderBy('p.nometud', 'ASC')
            ->getQuery()
            ->getResult();
    }
    public function findBySoldeEtudiant($annee,$ids): array
    {
        return $this->createQueryBuilder('p')
            ->where('p.anneescolaires = :annee')
            ->andwhere('p.enattente = 1')
            ->andwhere('p.siteiua = :ids')
            ->andwhere('p.desister = 0')
            ->andWhere('p.deletedAt IS NULL')
            ->andWhere('(p.formationcontinuesoir = 1 OR p.formatcontligne = 1)')
            ->setParameter('ids', $ids)
            ->setParameter('annee', $annee)
            ->orderBy('p.nometud', 'ASC')
            ->getQuery()
            ->getResult();
    }
    public function findBySoldeEtudiantAn($annee,$ids): array
    {
        return $this->createQueryBuilder('p')
            ->where('p.anneescolaires = :annee')
            ->andwhere('p.enattente = 1')
            ->andwhere('p.siteiua = :ids')
            ->andwhere('p.solde = 0')
            ->andwhere('p.montant > 0')
            ->andwhere('p.desister = 0')
            ->andWhere('p.deletedAt IS NULL')
            ->setParameter('ids', $ids)
            ->setParameter('annee', $annee)
            ->orderBy('p.nometud', 'ASC')
            ->getQuery()
            ->getResult();
    }
    public function findByNonSoldeEtudiantAn($idannee,$ids): array
    {
        return $this->createQueryBuilder('p')
            ->where('p.anneescolaires = :annee')
            ->andwhere('p.siteiua = :ids')
            ->andwhere('p.enattente = 1')
            ->andwhere('p.solde > 0')
            ->andwhere('p.desister = 0')
            ->andWhere('p.deletedAt IS NULL')
            ->setParameter('ids', $ids)
            ->setParameter('annee', $idannee)
            ->orderBy('p.nometud', 'ASC')
            ->orderBy('p.prenometud', 'ASC')
            ->getQuery()
            ->getResult();
    }
    public function findBySoldeEtudiantsToutFc($idannee,$ids): array
    {
        return $this->createQueryBuilder('p')
            ->where('p.anneescolaires = :annee')
            ->andwhere('p.enattente = 1')
            ->andwhere('p.siteiua = :ids')
            ->andwhere('p.desister = 0')
            ->andWhere('p.deletedAt IS NULL')
            ->andWhere('(p.formationcontinuesoir = 1 OR p.formatcontligne = 1)')
            ->setParameter('ids', $ids)
            ->setParameter('annee', $idannee)
            ->orderBy('p.nometud', 'ASC')
            ->getQuery()
            ->getResult();
    }
    public function findBySoldeEtudiantsTout($idannee,$ids): array
    {
        return $this->createQueryBuilder('p')
            ->where('p.anneescolaires = :annee')
            ->andwhere('p.enattente = 1')
            ->andwhere('p.siteiua = :ids')
            ->andwhere('p.desister = 0')
            ->andWhere('p.deletedAt IS NULL')
            ->setParameter('ids', $ids)
            ->setParameter('annee', $idannee)
            ->orderBy('p.nometud', 'ASC')
            ->getQuery()
            ->getResult();
    }
    public function findBySoldeEtudiants($idannee,$ids): array
    {
        return $this->createQueryBuilder('p')
            ->where('p.anneescolaires = :annee')
            ->andwhere('p.enattente = 1')
            ->andwhere('p.siteiua = :ids')
            ->andwhere('p.solde > 0')
            ->andwhere('p.desister = 0')
            ->andWhere('p.deletedAt IS NULL')
            ->setParameter('ids', $ids)
            ->setParameter('annee', $idannee)
            ->orderBy('p.nometud', 'ASC')
            ->getQuery()
            ->getResult();
    }
    public function findBySoldeEtudiantsFormIn($idannee,$ids): array
    {
        return $this->createQueryBuilder('p')
            ->where('p.anneescolaires = :annee')
            ->andwhere('p.siteiua = :ids')
            ->andwhere('p.enattente = 1')
            ->andwhere('p.desister = 0')
            ->andWhere('p.deletedAt IS NULL')
            ->andWhere('(p.formationcontinuesoir = 0)')
            ->andWhere('(p.formatcontligne = 0)')
            ->setParameter('ids', $ids)
            ->setParameter('annee', $idannee)
            ->orderBy('p.nometud', 'ASC')
            ->getQuery()
            ->getResult();
    }
    public function findBySoldeEtudiantsNegatif($idannee,$ids): array
    {
        return $this->createQueryBuilder('p')
            ->where('p.anneescolaires = :annee')
            ->andwhere('p.enattente = 1')
            ->andwhere('p.siteiua = :ids')
            ->andwhere('p.solde < 0')
            ->andwhere('p.montant > 0')
            ->andwhere('p.desister = 0')
            ->andWhere('p.deletedAt IS NULL')
            ->setParameter('ids', $ids)
            ->setParameter('annee', $idannee)
            ->orderBy('p.nometud', 'ASC')
            ->addOrderBy('p.prenometud', 'ASC') 
            ->getQuery()
            ->getResult();
    }
    public function findBySoldeEtudiantsNegatifclasse($idannee,$classe,$ids): array
    {
        return $this->createQueryBuilder('p')
            ->where('p.anneescolaires = :annee')
            ->andwhere('p.codclass = :classe')
            ->andwhere('p.siteiua = :ids')
            ->andwhere('p.enattente = 1')
            ->andwhere('p.solde < 0')
            ->andwhere('p.montant > 0')
            ->andwhere('p.desister = 0')
            ->andWhere('p.deletedAt IS NULL')
            ->setParameter('ids', $ids)
            ->setParameter('annee', $idannee)
            ->setParameter('classe', $classe)
            ->orderBy('p.nometud', 'ASC')
            ->addOrderBy('p.prenometud', 'ASC') 
            ->getQuery()
            ->getResult();
    }
    public function findBySoldeEtudiantsNegatifparcours($idannee,$ids): array
    {
        return $this->createQueryBuilder('p')
            ->where('p.anneescolaires = :annee')
            ->andwhere('p.enattente = 1')
            ->andwhere('p.siteiua = :ids')
            ->andwhere('p.cumulmontant = 0')
            ->andwhere('p.cumulsold = 0')
            ->andWhere('p.deletedAt IS NULL')
            ->setParameter('ids', $ids)
            ->setParameter('annee', $idannee)
            ->orderBy('p.nometud', 'ASC')
            ->addOrderBy('p.prenometud', 'ASC') 
            ->getQuery()
            ->getResult();
    }
    public function findBysoldeperiodetud($idannee, $classe,$ids): array
    {
        return $this->createQueryBuilder('i')
            ->innerJoin(Anneescolaire::class, 'a', 'WITH', 'a.id = i.anneescolaires') // Jointure avec 'anneescolaires'
            ->innerJoin(Paiecumul::class, 'p', 'WITH', 'a.libelleannee = p.codannscol AND i.matetud = p.matetud') // Jointure personnalisée avec 'paiecumul'
            ->where('i.anneescolaires = :annee')
            ->andWhere('i.codclass = :classe')
            ->andWhere('i.enattente = 1')
            ->andWhere('i.montant > 0')
            ->andWhere('i.desister = 0')
            ->andWhere('i.siteiua = :ids')
            ->andWhere('i.deletedAt IS NULL')
            ->setParameter('ids', $ids)
            ->setParameter('annee', $idannee)
            ->setParameter('classe', $classe)
            ->select('i, SUM(p.montantverse) AS totalMontantVerse') // Sélection des champs et somme
            ->groupBy('i.id') // Groupement par l'entité principale
            ->orderBy('i.nometud', 'ASC')
            ->getQuery()
            ->getResult();
    }
    public function findBysoldeperiodetudan($idannee,$ids): array
    {
        return $this->createQueryBuilder('i')
            ->innerJoin(Anneescolaire::class, 'a', 'WITH', 'a.id = i.anneescolaires') // Jointure avec 'anneescolaires'
            ->innerJoin(Paiecumul::class, 'p', 'WITH', 'a.libelleannee = p.codannscol AND i.matetud = p.matetud') // Jointure personnalisée avec 'paiecumul'
            ->where('i.anneescolaires = :annee')
            ->andWhere('i.enattente = 1')
            ->andWhere('i.montant > 0')
            ->andWhere('i.desister = 0')
            ->andWhere('i.siteiua = :ids')
            ->andWhere('i.deletedAt IS NULL')
            ->setParameter('ids', $ids)
            ->setParameter('annee', $idannee)
            ->select('i, SUM(p.montantverse) AS totalMontantVerse') // Sélection des champs et somme
            ->groupBy('i.id') // Groupement par l'entité principale
            ->orderBy('i.nometud', 'ASC')
            ->getQuery()
            ->getResult();
    }
    public function findByrelance($idannee,$classe, $ids): array
    {
        return $this->createQueryBuilder('p') // 'p' est pour 'inscriptions'
        ->where('p.anneescolaires = :annee')        // Filtrer par l'année scolaire
        ->andWhere('p.codclass = :classe')             // Filtrer par classe
        ->andWhere('p.siteiua = :ids')           
        ->andWhere('p.enattente = 1')              // Filtrer par statut "en attente"
        ->andWhere('p.desister = 0')     
        ->andWhere('p.deletedAt IS NULL')      
        ->setParameter('ids', $ids)         
        ->setParameter('annee', $idannee)          // Définir l'année scolaire
        ->setParameter('classe', $classe)          // Définir la classe
        ->orderBy('p.nometud', 'ASC')              // Trier par nom
        ->getQuery()
        ->getResult();
    }
    public function findnombreEleveParClasse($annee,$ids): array
    {
        return $this->createQueryBuilder('i')
            ->select('i.codclass AS classe', 'COUNT(i.id) AS nombreEleves')
            ->where('i.anneescolaires = :annee')
            ->andwhere('i.enattente = 1')
            ->andwhere('i.desister = 0')
            ->andWhere('i.deletedAt IS NULL')
            ->andwhere('i.siteiua = :ids')
            ->setParameter('ids', $ids)
            ->setParameter('annee', $annee)
            ->groupBy('i.codclass')
            ->orderBy('i.codclass', 'ASC')
            ->getQuery()
            ->getResult();
    }
    public function findEleveAvecReducParAnneescolaire($idanneescolaire,$ids): array  
    {  
        return $this->createQueryBuilder('i')  
            ->innerJoin('i.etudiants', 'e')  
            ->where('i.anneescolaires = :annee')  
            ->andWhere('i.siteiua = :ids')  
            ->andWhere('i.mtreduction > 0')  
            ->andWhere('i.enattente = 1')  
            ->andWhere('i.desister = 0')  
            ->andWhere('i.deletedAt IS NULL')
            ->orderBy('e.nometud', 'ASC')  
            ->setParameter('ids', $ids)  
            ->setParameter('annee', $idanneescolaire)  
            ->getQuery()  
            ->getResult();  
    }
    public function findEtudiantsByClassAndYear($idanneescolaire, $codclass, $ids): array  
    {  
        return $this->createQueryBuilder('i')  
            ->innerJoin('i.etudiants', 'e')  
            ->where('i.anneescolaires = :annee')  
            ->andWhere('i.codclass = :codclass')  
            ->andWhere('i.siteiua = :ids')  
            ->andWhere('i.enattente = 1')  
            ->andWhere('i.desister = 0')  
            ->andWhere('i.deletedAt IS NULL')
            ->setParameter('annee', $idanneescolaire)
            ->setParameter('codclass', $codclass)
            ->setParameter('ids', $ids)
            ->orderBy('e.nometud', 'ASC')  
            ->getQuery()  
            ->getResult();  
    }
    public function findEtudiantsByClassAndYearWithFilters($idanneescolaire, $codclass, $ids): array  
    {  
        return $this->createQueryBuilder('i')  
            ->innerJoin('i.etudiants', 'e')  
            ->where('i.anneescolaires = :annee')  
            ->andWhere('i.codclass = :codclass')
            ->andWhere('i.siteiua = :ids')    
            ->andWhere('i.enattente = 1')  
            ->andWhere('i.desister = 0')   
            ->andWhere('i.deletedAt IS NULL') 
            ->setParameter('annee', $idanneescolaire)
            ->setParameter('codclass', $codclass)
            ->setParameter('ids', $ids)
            ->orderBy('e.nometud', 'ASC')  
            ->getQuery()  
            ->getResult();  
    }
    public function findEtudiantsWithMailByClassAndYear($idanneescolaire, $codclass, $ids): array
    {
        return $this->createQueryBuilder('i')
            ->innerJoin('i.etudiants', 'e') 
            ->leftJoin('i.niveaus', 'n')
            ->where('i.anneescolaires = :annee') 
            ->andWhere('i.codclass = :codclass') 
            ->andWhere('i.siteiua = :ids')    
            ->andWhere('i.enattente = 1') 
            ->andWhere('i.desister = 0') 
            ->andWhere('i.deletedAt IS NULL')
            ->setParameter('annee', $idanneescolaire)
            ->setParameter('codclass', $codclass)
            ->setParameter('ids', $ids)
            ->select('e.matetud, e.nometud, e.prenometud, e.mail, i.filiere, i.codclass, n.libelleniveau as niveauLibelle') 
            ->orderBy('e.nometud', 'ASC')
            ->getQuery()
            ->getResult();
    }
    public function findEtudiantsWithNafByClassAndYear($idanneescolaire, $codclass, $ids): array  
    {     
        return $this->createQueryBuilder('i')  
            ->innerJoin('i.etudiants', 'e')   
            ->where('i.anneescolaires = :annee')  
            ->andWhere('i.codclass = :codclass')  
            ->andWhere('i.siteiua = :ids')  
            ->andWhere('i.enattente = 1')   
            ->andWhere('i.desister = 0')  
            ->andWhere('i.deletedAt IS NULL')
            ->andWhere('i.oriente = 0') 
            ->setParameter('annee', $idanneescolaire)  
            ->setParameter('codclass', $codclass)  
            ->setParameter('ids', $ids)  
            ->orderBy('e.nometud', 'ASC')  
            ->getQuery()  
            ->getResult();  
    } 
    public function findEtudiantsWithMesrByClassAndYear($idanneescolaire, $codclass, $ids): array  
    {  
        return $this->createQueryBuilder('i')  
            ->innerJoin('i.etudiants', 'e')   
            ->where('i.anneescolaires = :annee')  
            ->andWhere('i.codclass = :codclass')  
            ->andWhere('i.siteiua = :ids')  
            ->andWhere('i.enattente = 1')   
            ->andWhere('i.desister = 0')  
            ->andWhere('i.deletedAt IS NULL') 
            ->setParameter('annee', $idanneescolaire)  
            ->setParameter('codclass', $codclass)  
            ->setParameter('ids', $ids)  
            ->orderBy('e.nometud', 'ASC')  
            ->getQuery()  
            ->getResult();  
    }
    public function findnombreEleveParClasseperodique($annee,$datdeb,$datfin,$ids): array
    {
        return $this->createQueryBuilder('i')
            ->select('i.codclass AS classe', 'COUNT(i.id) AS nombreEleves')
            ->where('i.anneescolaires = :annee')
            ->andwhere('i.dateinscription BETWEEN :datdeb AND :datfin')
            ->andwhere('i.enattente = 1')
            ->andwhere('i.desister = 0')
            ->andwhere('i.siteiua = :ids')
            ->andWhere('i.deletedAt IS NULL')
            ->setParameter('ids', $ids)
            ->setParameter('annee', $annee)
            ->setParameter('datdeb', $datdeb->format('Y-m-d'))
            ->setParameter('datfin', $datfin->format('Y-m-d'))
            ->groupBy('i.codclass')
            ->orderBy('i.codclass', 'ASC')
            ->getQuery()
            ->getResult();
    }
    public function findnombreEleveParClasseNiveauperodique($annee,$datdeb,$datfin,$ids): array
    {
        return $this->createQueryBuilder('i')
            ->select('i.codclass AS classe', 'n.libelleniveau AS niveau', 'COUNT(i.id) AS nombreEleves')
            ->join('i.niveaus', 'n')
            ->where('i.anneescolaires = :annee')
            ->andwhere('i.dateinscription BETWEEN :datdeb AND :datfin')
            ->andwhere('i.enattente = 1')
            ->andwhere('i.desister = 0')
            ->andwhere('i.siteiua = :ids')
            ->andWhere('i.deletedAt IS NULL')
            ->setParameter('ids', $ids)
            ->setParameter('annee', $annee)
            ->setParameter('datdeb', $datdeb->format('Y-m-d'))
            ->setParameter('datfin', $datfin->format('Y-m-d'))
            ->groupBy('n.libelleniveau')
            ->addGroupBy('i.codclass')
            ->orderBy('i.codclass', 'ASC')
            ->getQuery()
            ->getResult();
    }
    public function findnombreEleveParClassefiliereperodique($annee,$datdeb,$datfin,$ids): array
    {
        return $this->createQueryBuilder('i')
            ->Select('i.codclass AS classe', 'f.libellefiliere AS filiere', 'COUNT(i.id) AS nombreEleves')
            ->join('i.filieres', 'f')
            ->where('i.anneescolaires = :annee')
            ->andwhere('i.dateinscription BETWEEN :datdeb AND :datfin')
            ->andwhere('i.enattente = 1')
            ->andwhere('i.desister = 0')
            ->andwhere('i.siteiua = :ids')
            ->andWhere('i.deletedAt IS NULL')
            ->setParameter('ids', $ids)
            ->setParameter('annee', $annee)
            ->setParameter('datdeb', $datdeb->format('Y-m-d'))
            ->setParameter('datfin', $datfin->format('Y-m-d'))
            ->groupBy('f.libellefiliere')
            ->addGroupBy('i.codclass')
            ->orderBy('i.codclass', 'ASC')
            ->getQuery()
            ->getResult();
    }
    public function findbyetudinscritparclasse($annee,$classe,$datdeb,$datfin,$ids): array
    {
        return $this->createQueryBuilder('i')
        ->where('i.anneescolaires = :annee')
        ->andwhere('i.codclass= :classe')
        ->andwhere('i.dateinscription BETWEEN :datdeb AND :datfin')
        ->andwhere('i.enattente = 1')
        ->andwhere('i.desister = 0')
        ->andWhere('i.deletedAt IS NULL')
        ->andwhere('i.siteiua = :ids')
        ->setParameter('ids', $ids)
        ->setParameter('annee', $annee)
        ->setParameter('classe', $classe)
        ->setParameter('datdeb', $datdeb->format('Y-m-d'))
        ->setParameter('datfin', $datfin->format('Y-m-d'))
        ->orderBy('i.matetud', 'ASC')
        ->getQuery()
        ->getResult();
    }
    public function findbyetudinscritparannee($annee,$datdeb,$datfin,$ids): array
    {
        return $this->createQueryBuilder('i')
        ->where('i.anneescolaires = :annee')
        ->andwhere('i.dateinscription BETWEEN :datdeb AND :datfin')
        ->andwhere('i.enattente = 1')
        ->andwhere('i.desister = 0')
        ->andWhere('i.deletedAt IS NULL')
        ->andwhere('i.siteiua = :ids')
        ->setParameter('ids', $ids)
        ->setParameter('annee', $annee)
        ->setParameter('datdeb', $datdeb->format('Y-m-d'))
        ->setParameter('datfin', $datfin->format('Y-m-d'))
        ->orderBy('i.matetud', 'ASC')
        ->getQuery()
        ->getResult();
    }
    public function findByDepartementEtRegroupement($annee,$ids): array
    {
        return $this->createQueryBuilder('i')
            ->select('
                f.libellefiliere AS filiereLibelle,
                n.libelleniveau AS niveauLibelle,
                SUM(i.totmt) AS totalScolarite,
                SUM(i.montant) AS totalReglement,
                SUM(i.solde) AS totalSolde
            ')
            ->join('i.filieres', 'f') 
            ->join('i.niveaus', 'n')  
            ->where('i.anneescolaires = :annee')
            ->andWhere('i.siteiua = :ids')
            ->andWhere('i.enattente = 1')
            ->andWhere('i.desister = 0')
            ->andWhere('i.deletedAt IS NULL')
            ->setParameter('ids', $ids)
            ->setParameter('annee', $annee)
            ->groupBy('f.libellefiliere, n.libelleniveau')
            ->orderBy('f.libellefiliere', 'ASC')
            ->addOrderBy('n.libelleniveau', 'ASC')
            ->getQuery()
            ->getResult();
    }  
    public function findbyEcheanceIndividuel($annee,$matetud,$ids): ?object
    {
        return $this->createQueryBuilder('i')
        ->where('i.anneescolaires = :annee')
        ->andWhere('i.matetud = :matetud')
        ->andWhere('i.siteiua = :ids')
        ->andWhere('i.deletedAt IS NULL')
        ->setParameter('annee', $annee)
        ->setParameter('matetud', $matetud)
        ->setParameter('ids', $ids)
        ->getQuery()
        ->getOneOrNullResult();
    }
    public function findbyecheancesitclasse($annee,$classe,$ids): array
    {
        return $this->createQueryBuilder('i')
        ->where('i.anneescolaires = :annee')
        ->andWhere('i.codclass = :classe')
        ->andWhere('i.siteiua = :ids')
        ->andWhere('i.enattente = 1')
        ->andWhere('i.desister = 0')
        ->andWhere('i.mtremise < 0')
        ->andWhere('i.deletedAt IS NULL')
        ->setParameter('annee',$annee)
        ->setParameter('ids',$ids)
        ->setParameter('classe',$classe)
        ->getQuery()
        ->getResult();
    }
    public function findbyecheancesitannee($annee,$ids): array
    {
        return $this->createQueryBuilder('i')
        ->where('i.anneescolaires = :annee')
        ->andWhere('i.enattente = 1')
        ->andWhere('i.siteiua = :ids')
        ->andWhere('i.desister = 0')
        ->andWhere('i.deletedAt IS NULL')
        ->setParameter('ids',$ids)
        ->setParameter('annee',$annee)
        ->getQuery()
        ->getResult();
    }  
    public function findByMensualiteAnnee($annee): array
    {
        return $this->createQueryBuilder('i')
            ->innerJoin(Anneescolaire::class, 'a', 'WITH', 'i.anneescolaires = a.id')
            ->innerJoin(Paiement::class, 'p', 'WITH', 'i.matetud = p.matetud AND p.codeanneescolaire = a.libelleannee')
            ->where('p.codeanneescolaire = :annee')
            ->andWhere('i.enattente = 1')
            ->andWhere('i.desister = 0')
            ->andWhere('p.reajust = 0')
            ->andWhere('i.deletedAt IS NULL')
            ->andWhere('p.deletedAt IS NULL')
            ->setParameter('annee', $annee) // Définir le paramètre
            ->orderBy('i.nometud', 'ASC')
            ->getQuery()
            ->getResult();
    }
    public function findbyEtudVilleIns($annee,$ids): array
    {
        return $this->createQueryBuilder('i')
        ->join('i.etudiants', 'e', 'WITH', 'i.matetud = e.matetud')
        ->addSelect('e.adresseetudiant as adresse,
                     e.mail as mail,
                     e.villebac AS ville,
                     e.ecoleprove AS ecole
                     ')
        ->where('i.anneescolaires = :annee')
        ->andWhere('i.enattente = 1')
        ->andWhere('i.inscription = 1')
        ->andWhere('i.siteiua = :ids')
        ->andWhere('i.desister = 0')
        ->andWhere('i.deletedAt IS NULL')
        ->setParameter('ids',$ids)
        ->setParameter('annee',$annee)
        ->orderBy('i.nometud', 'ASC')
        ->addOrderBy('i.prenometud', 'ASC')
        ->getQuery()
        ->getResult();
    }  
    public function findbyEtudVilleReins($annee,$ids): array
    {
        return $this->createQueryBuilder('i')
        ->join('i.etudiants', 'e', 'WITH', 'i.matetud = e.matetud')
        ->addSelect('e.adresseetudiant as adresse,
                    e.mail as mail,
                    e.villebac AS ville,
                    e.ecoleprove AS ecole
                    ')
        ->where('i.anneescolaires = :annee')
        ->andWhere('i.enattente = 1')
        ->andWhere('i.reinscription = 1')
        ->andWhere('i.siteiua = :ids')
        ->andWhere('i.desister = 0')
        ->andWhere('i.deletedAt IS NULL')
        ->setParameter('ids',$ids)
        ->setParameter('annee',$annee)
        ->orderBy('i.nometud', 'ASC')
        ->addOrderBy('i.prenometud', 'ASC')
        ->getQuery()
        ->getResult();
    }  
    public function findbyEtudVille($annee,$ids): array
    {
        return $this->createQueryBuilder('i')
        ->join('i.etudiants', 'e', 'WITH', 'i.matetud = e.matetud')
        ->addSelect('e.adresseetudiant as adresse,
                    e.mail as mail,
                    e.villebac AS ville,
                    e.ecoleprove AS ecole
                    ')
        ->where('i.anneescolaires = :annee')
        ->andWhere('i.enattente = 1')
        ->andWhere('i.siteiua = :ids')
        ->andWhere('i.desister = 0')
        ->andWhere('i.deletedAt IS NULL')
        ->setParameter('ids',$ids)
        ->setParameter('annee',$annee)
        ->orderBy('i.nometud', 'ASC')
        ->addOrderBy('i.prenometud', 'ASC')
        ->getQuery()
        ->getResult();
    }
    public function findByImport($idannee,$datdeb, $datfin,$ids): array
    {
        return $this->createQueryBuilder('i')
        ->where('i.anneescolaires = :annee')
        ->andWhere('i.dateinscription BETWEEN :datdeb AND :datfin')
        ->andWhere('i.siteiua = :ids')
        ->andWhere('i.enattente = 1')
        ->andWhere('i.deletedAt IS NULL')
        ->setParameter('annee', $idannee)
        ->setParameter('datdeb', $datdeb->format('Y-m-d'))
        ->setParameter('datfin', $datfin->format('Y-m-d'))
        ->setParameter('ids', $ids)
        ->getQuery()
        ->getResult();
    }
    public function findbyclassereprise($idannee,$classe,$ids): array
    {
        return $this->createQueryBuilder('i')
        ->join('i.etudiants', 'e', 'WITH', 'i.matetud = e.matetud')
        ->where('i.anneescolaires = :annee')
        ->andWhere('i.codclass = :classe')
        ->andWhere('i.siteiua = :ids')
        ->andWhere('i.enattente = 1')
        ->andWhere('i.desister = 0')
        ->andWhere('i.doublereinscript = 1')
        ->andWhere('i.deletedAt IS NULL')
        ->setParameter('annee', $idannee)
        ->setParameter('classe', $classe)
        ->setParameter('ids', $ids)
        ->getQuery()
        ->getResult();
    }
    public function findbyniveaureprise($idannee,$idniveau,$ids): array
    {
        return $this->createQueryBuilder('i')
        ->join('i.etudiants', 'e', 'WITH', 'i.matetud = e.matetud')
        ->where('i.anneescolaires = :annee')
        ->andWhere('i.niveaus = :niveau')
        ->andWhere('i.siteiua = :ids')
        ->andWhere('i.enattente = 1')
        ->andWhere('i.desister = 0')
        ->andWhere('i.doublereinscript = 1')
        ->andWhere('i.deletedAt IS NULL')
        ->setParameter('annee', $idannee)
        ->setParameter('niveau', $idniveau)
        ->setParameter('ids', $ids)
        ->getQuery()
        ->getResult();
    }
    public function findbyanneereprise($idannee,$ids): array
    {
        return $this->createQueryBuilder('i')
        ->join('i.etudiants', 'e', 'WITH', 'i.matetud = e.matetud')
        ->where('i.anneescolaires = :annee')
        ->andWhere('i.siteiua = :ids')
        ->andWhere('i.enattente = 1')
        ->andWhere('i.desister = 0')
        ->andWhere('i.doublereinscript = 1')
        ->andWhere('i.deletedAt IS NULL')
        ->setParameter('annee', $idannee)
        ->setParameter('ids', $ids)
        ->getQuery()
        ->getResult();
    }
    public function findbycontactfiliere($idannee, $idniveau, $idfiliere, $ids): array
    {
        return $this->createQueryBuilder('i')
        ->join('i.etudiants', 'e', 'WITH', 'i.matetud = e.matetud')
        ->where('i.anneescolaires = :annee')
        ->andWhere('i.niveaus = :niveau')
        ->andWhere('i.filieres = :filiere')
        ->andWhere('i.siteiua = :ids')
        ->andWhere('i.enattente = 1')
        ->andWhere('i.desister = 0')
        ->andWhere('i.deletedAt IS NULL')
        ->setParameter('annee', $idannee)
        ->setParameter('niveau', $idniveau)
        ->setParameter('filiere', $idfiliere)
        ->setParameter('ids', $ids)
        ->getQuery()
        ->getResult();
    }
    public function findByfiliereannee($annee,$ids): array
    {
        return $this->createQueryBuilder('i')
            ->select('DISTINCT f.codefiliere AS filiere, n.libelleniveau AS niveau')
            ->join('i.filieres', 'f')
            ->join('i.niveaus', 'n')
            ->where('i.anneescolaires = :annee')
            ->andWhere('i.deletedAt IS NULL')
            ->andwhere('i.siteiua = :ids')
            ->setParameter('ids', $ids)
            ->setParameter('annee', $annee)
            ->orderBy('n.libelleniveau', 'ASC')
            ->addOrderBy('f.libellefiliere', 'ASC')
            ->getQuery()
            ->getResult();
    }
    public function findbylistIns($annee,$datdeb,$datfin,$ids): array
    {
        return $this->createQueryBuilder('i')
        ->join('i.etudiants', 'e', 'WITH', 'i.matetud = e.matetud')
        ->where('i.anneescolaires = :annee')
        ->andwhere('i.dateinscription BETWEEN :datdeb AND :datfin')
        ->andWhere('i.enattente = 1')
        ->andWhere('i.inscription = 1')
        ->andWhere('i.siteiua = :ids')
        ->andWhere('i.desister = 0')
        ->andWhere('i.deletedAt IS NULL')
        ->setParameter('ids',$ids)
        ->setParameter('datdeb', $datdeb->format('Y-m-d'))
        ->setParameter('datfin', $datfin->format('Y-m-d'))
        ->setParameter('annee',$annee)
        ->orderBy('i.nometud', 'ASC')
        ->addOrderBy('i.prenometud', 'ASC')
        ->getQuery()
        ->getResult();
    }  
    public function findbylistReins($annee,$datdeb,$datfin,$ids): array
    {
        return $this->createQueryBuilder('i')
        ->join('i.etudiants', 'e', 'WITH', 'i.matetud = e.matetud')
        ->where('i.anneescolaires = :annee')
        ->andwhere('i.dateinscription BETWEEN :datdeb AND :datfin')
        ->andWhere('i.enattente = 1')
        ->andWhere('i.reinscription = 1')
        ->andWhere('i.siteiua = :ids')
        ->andWhere('i.desister = 0')
        ->andWhere('i.deletedAt IS NULL')
        ->setParameter('ids',$ids)
        ->setParameter('datdeb', $datdeb->format('Y-m-d'))
        ->setParameter('datfin', $datfin->format('Y-m-d'))
        ->setParameter('annee',$annee)
        ->orderBy('i.nometud', 'ASC')
        ->addOrderBy('i.prenometud', 'ASC')
        ->getQuery()
        ->getResult();
    }  
    public function findbylistbadge($idfiliere,$idannee,$datdeb,$datfin,$ids): array
    {
        return $this->createQueryBuilder('i')
        ->join('i.etudiants', 'e', 'WITH', 'i.matetud = e.matetud')
        ->where('i.anneescolaires = :annee')
        ->andWhere('i.filieres = :filiere')
        ->andwhere('i.dateinscription BETWEEN :datdeb AND :datfin')
        ->andWhere('i.enattente = 1')
        ->andWhere('i.siteiua = :ids')
        ->andWhere('i.deletedAt IS NULL')
        ->setParameter('ids',$ids)
        ->setParameter('datdeb', $datdeb->format('Y-m-d'))
        ->setParameter('datfin', $datfin->format('Y-m-d'))
        ->setParameter('annee',$idannee)
        ->setParameter('filiere',$idfiliere)
        ->orderBy('i.matetud', 'ASC')
        ->getQuery()
        ->getResult();
    } 
    public function findBylistenominatif($classe,$idannee,$ids): array
    {
        return $this->createQueryBuilder('i')
        ->join('i.etudiants', 'e', 'WITH', 'i.matetud = e.matetud')
        ->where('i.anneescolaires = :annee')
        ->andWhere('i.codclass = :classe')
        ->andWhere('i.enattente = 1')
        ->andWhere('i.desister = 0')
        ->andWhere('i.siteiua = :ids')
        ->andWhere('i.deletedAt IS NULL')
        ->setParameter('ids',$ids)
        ->setParameter('annee',$idannee)
        ->setParameter('classe',$classe)
        ->orderBy('i.nometud', 'ASC')
        ->addOrderBy('i.prenometud', 'ASC')
        ->getQuery()
        ->getResult();
    }
    public function findByrecensementniveau($idniveau,$idannee,$ids): array
    {
        return $this->createQueryBuilder('i')
        ->join('i.etudiants', 'e', 'WITH', 'i.matetud = e.matetud')
        ->where('i.anneescolaires = :annee')
        ->andWhere('i.niveaus = :niveau')
        ->andWhere('i.enattente = 1')
        ->andWhere('i.desister = 0')
        ->andWhere('i.siteiua = :ids')
        ->andWhere('i.deletedAt IS NULL')
        ->setParameter('ids',$ids)
        ->setParameter('annee',$idannee)
        ->setParameter('niveau',$idniveau)
        ->orderBy('i.nometud','ASC')
        ->addOrderBy('i.prenometud', 'ASC')
        ->getQuery()
        ->getResult();
    }
    public function findbyeffectiftotal($idannee,$ids): array
    {
        return $this->createQueryBuilder('i')
        ->select(' e.genreetud AS sexe, COUNT(i.id) AS effectif')
        ->join('i.etudiants', 'e', 'WITH', 'i.matetud = e.matetud')
        ->where('i.anneescolaires = :annee')
        ->andWhere('i.enattente = 1')
        ->andWhere('i.desister = 0')
        ->andWhere('i.siteiua = :ids')
        ->andWhere('i.deletedAt IS NULL')
        ->setParameter('ids',$ids)
        ->setParameter('annee',$idannee)
        ->groupBy('e.genreetud','ASC')
        ->getQuery()
        ->getResult();
    }
    public function findByAssure($idannee, $classe, $datdeb, $datfin, $ids): array
    {
        return $this->createQueryBuilder('i')
        ->join('i.etudiants', 'e', 'WITH', 'i.matetud = e.matetud')
        ->where('i.anneescolaires = :annee')
        ->andWhere('i.codclass = :classe')
        ->andwhere('i.dateinscription BETWEEN :datdeb AND :datfin')
        ->andWhere('i.enattente = 1')
        ->andWhere('i.desister = 0')
        ->andWhere('i.siteiua = :ids')
        ->andWhere('i.deletedAt IS NULL')
        ->setParameter('ids',$ids)
        ->setParameter('annee',$idannee)
        ->setParameter('classe',$classe)
        ->setParameter('datdeb',$datdeb->format('Y-m-d'))
        ->setParameter('datfin',$datfin->format('Y-m-d'))
        ->orderBy('i.codclass','ASC')
        ->getQuery()
        ->getResult();
    }
    public function findByAssureAns($idannee, $ids): array
    {
        return $this->createQueryBuilder('i')
        ->join('i.etudiants', 'e', 'WITH', 'i.matetud = e.matetud')
        ->where('i.anneescolaires = :annee')
        ->andWhere('i.enattente = 1')
        ->andWhere('i.desister = 0')
        ->andWhere('i.siteiua = :ids')
        ->andWhere('i.deletedAt IS NULL')
        ->setParameter('ids',$ids)
        ->setParameter('annee',$idannee)
        ->orderBy('i.codclass','ASC')
        ->getQuery()
        ->getResult();
    }
    public function findByNationalite($idannee, $classe, $ids): array
    {
        return $this->createQueryBuilder('i')
        ->join('i.etudiants', 'e', 'WITH', 'i.matetud = e.matetud')
        ->where('i.anneescolaires = :annee')
        ->andWhere('i.codclass = :classe')
        ->andWhere('i.enattente = 1')
        ->andWhere('i.desister = 0')
        ->andWhere('i.siteiua = :ids')
        ->andWhere('i.deletedAt IS NULL')
        ->setParameter('ids',$ids)
        ->setParameter('classe',$classe)
        ->setParameter('annee',$idannee)
        ->orderBy('e.nationalite','ASC')
        ->addOrderBy('e.genreetud','ASC')
        ->getQuery()
        ->getResult();
    }
  public function findByEtranger($idannee, $ids): array
    {
        return $this->createQueryBuilder('i')
            ->join('i.etudiants', 'e', 'WITH', 'i.matetud = e.matetud')
            ->where('i.anneescolaires = :annee')
            ->andWhere('e.nationalite NOT IN (:nationalite)')
            ->andWhere('i.enattente = 1')
            ->andWhere('i.desister = 0')
            ->andWhere('i.siteiua = :ids')
            ->andWhere('i.deletedAt IS NULL')
            ->setParameter('ids', $ids)
            ->setParameter('nationalite', ['ivoirienne', 'ivoirien'])
            ->setParameter('annee', $idannee)
            ->orderBy('e.nometud', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
