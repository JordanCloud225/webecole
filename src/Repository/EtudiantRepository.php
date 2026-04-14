<?php

namespace App\Repository;

use App\Entity\Etudiant;
use App\Entity\Inscription;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Etudiant>
 */
class EtudiantRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Etudiant::class);
    }


    public function getListeEtudiant(array $criteria, $orderBy = null, $limit = null, $offset = null): array
    {
        $qb = $this->createQueryBuilder('n');
        $qb->where('n.deletedAt is NULL');
        // $qb->andWhere('n.siteiua = :ids');
        // $qb->setParameter('ids' , '1');

        if(array_key_exists('search', $criteria)){
            $qb->andWhere($qb->expr()->like('n.matetud',':search'))
                ->setParameter('search', '%' .$criteria['search']. '%');
            unset($criteria['search']);

        }
        $qb->orderBy('n.id', $orderBy);

        if(null !== $limit){
            $qb->setMaxResults($limit);
        }

        if(null !== $offset){
            $qb->setFirstResult($offset);
        }
        $result = $qb->getQuery()->getResult();

        return $result;
    }

    //    /**
    //     * @return Etudiant[] Returns an array of Etudiant objects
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

       public function findbydeletedAt($ids): ?QueryBuilder
       {
           return $this->createQueryBuilder('e')
           ->andWhere('e.deletedAt IS NULL')
           ->andWhere('e.siteiua = :ids')
           ->setParameter('ids', $ids)
            ->orderBy('e.matetud', 'ASC')
           ;
       }
    public function findByConvoc($idannee,$classe,$matetud,$modalite,$ids): object
    {
        return $this->createQueryBuilder('e')
        ->join(Inscription::class, 'i', 'WITH', 'i.matetud = e.matetud')
        ->where('i.anneescolaires = :annee')
        ->andWhere('i.codclass = :classe')
        ->andWhere('i.matetud = :matetud')
        ->andWhere('i.siteiua = :ids')
        ->andWhere('i.modulationsins = :modalite')
        ->andWhere('i.enattente = 1')
        ->andWhere('i.mtsoldeconvo <= 0')
        ->andWhere('i.desister = 0')
        ->andWhere('e.deletedAt IS NULL')
        ->setParameter('annee', $idannee)
        ->setParameter('classe', $classe)
        ->setParameter('matetud', $matetud)
        ->setParameter('ids', $ids)
        ->setParameter('modalite', $modalite)
        ->getQuery()
        ->getOneOrNullResult();
    }
    public function findByConvocAffSold($idannee,$classe,$matetud,$ids): object
    {
        return $this->createQueryBuilder('e')
        ->join(Inscription::class, 'i', 'WITH', 'i.matetud = e.matetud')
        ->where('i.anneescolaires = :annee')
        ->andWhere('i.codclass = :classe')
        ->andWhere('i.matetud = :matetud')
        ->andWhere('i.modulationsins = :modalite')
        ->andWhere('i.siteiua = :ids')
        ->andWhere('i.enattente = 1')
        ->andWhere('i.mtsoldeconvo <= 450000')
        ->andWhere('i.desister = 0')
        ->andWhere('e.deletedAt IS NULL')
        ->setParameter('annee', $idannee)
        ->setParameter('classe', $classe)
        ->setParameter('matetud', $matetud)
        ->setParameter('ids', $ids)
        ->setParameter('modalite', 'modalite 7')
        ->getQuery()
        ->getOneOrNullResult();
    }
    public function findByConvocAffPaSold($idannee,$classe,$matetud,$ids): object
    {
        return $this->createQueryBuilder('e')
        ->join(Inscription::class, 'i', 'WITH', 'i.matetud = e.matetud')
        ->where('i.anneescolaires = :annee')
        ->andWhere('i.codclass = :classe')
        ->andWhere('i.matetud = :matetud')
        ->andWhere('i.modulationsins = :modalite')
        ->andWhere('i.siteiua = :ids')
        ->andWhere('i.enattente = 1')
        ->andWhere('i.mtsoldeconvo > 450000')
        ->andWhere('i.desister = 0')
        ->andWhere('e.deletedAt IS NULL')
        ->setParameter('annee', $idannee)
        ->setParameter('classe', $classe)
        ->setParameter('matetud', $matetud)
        ->setParameter('ids', $ids)
        ->setParameter('modalite', 'modalite 7')
        ->getQuery()
        ->getOneOrNullResult();
    }
    public function findByConvocNaffSold($idannee,$classe,$matetud,$ids): object
    {
        return $this->createQueryBuilder('e')
        ->join(Inscription::class, 'i', 'WITH', 'i.matetud = e.matetud')
        ->where('i.anneescolaires = :annee')
        ->andWhere('i.codclass = :classe')
        ->andWhere('i.matetud = :matetud')
        ->andWhere('i.siteiua = :ids')
        ->andWhere('i.modulationsins != :modalite')
        ->andWhere('i.enattente = 1')
        ->andWhere('i.mtsoldeconvo <= 0')
        ->andWhere('i.desister = 0')
        ->andWhere('e.deletedAt IS NULL')
        ->setParameter('annee', $idannee)
        ->setParameter('ids', $ids)
        ->setParameter('classe', $classe)
        ->setParameter('matetud', $matetud)
        ->setParameter('modalite', 'modalite 7')
        ->getQuery()
        ->getOneOrNullResult();
    }
    public function findByConvocNaffPaSold($idannee,$classe,$matetud,$ids): object
    {
        return $this->createQueryBuilder('e')
        ->join(Inscription::class, 'i', 'WITH', 'i.matetud = e.matetud')
        ->where('i.anneescolaires = :annee')
        ->andWhere('i.codclass = :classe')
        ->andWhere('i.matetud = :matetud')
        ->andWhere('i.siteiua = :ids')
        ->andWhere('i.modulationsins != :modalite')
        ->andWhere('i.enattente = 1')
        ->andWhere('i.mtsoldeconvo > 0')
        ->andWhere('i.desister = 0')
        ->andWhere('e.deletedAt IS NULL')
        ->setParameter('annee', $idannee)
        ->setParameter('classe', $classe)
        ->setParameter('matetud', $matetud)
        ->setParameter('ids', $ids)
        ->setParameter('modalite', 'modalite 7')
        ->getQuery()
        ->getOneOrNullResult();
    }
    public function findByattnonredevance($idannee,$matetud,$ids): array
    {
        return $this->createQueryBuilder('e')
        ->Join(Inscription::class, 'i', 'WITH', 'i.matetud = e.matetud')
        ->where('i.anneescolaires = :annee')
        ->andWhere('e.matetud = :matetud')
        ->andWhere('e.siteiua = :ids')
        ->andWhere('i.enattente = 1')
        ->andWhere('i.desister = 0')
        ->andWhere('e.deletedAt IS NULL')
        ->setParameter('annee', $idannee)
        ->setParameter('matetud', $matetud)
        ->setParameter('ids', $ids)
        ->getQuery()
        ->getResult();
    }
    public function findbyBadge($annee,$matetud,$ids): ?array
    {
        return $this->createQueryBuilder('e')
        ->join(Inscription::class,'i', 'WITH', 'i.matetud = e.matetud')
        ->Select('
                e.genreetud AS genre,
                e.nometud AS nom,
                e.prenometud AS prenom,
                e.datenaiss AS date,
                e.lieunaiss AS lieu,
                e.contactetudiant AS telephone,
                e.mailetud AS email,
                e.matnat AS matriculenat,
                e.bac AS serie,
                e.numtable AS tablebac,
                i.codclass AS classe
                ')
        ->where('i.anneescolaires = :annee')
        ->andWhere('e.matetud = :matetud')
        ->andWhere('e.siteiua = :ids')
        ->andWhere('e.deletedAt IS NULL')
        ->setParameter('matetud', $matetud)
        ->setParameter('annee', $annee)
        ->setParameter('ids', $ids)
        ->getQuery()
        ->getOneOrNullResult();
        ;
    }
}
