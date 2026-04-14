<?php

namespace App\Repository;

use App\Entity\Inscriptioncar;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Inscriptioncar>
 */
class InscriptioncarRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Inscriptioncar::class);
    }

    //    /**
    //     * @return Inscriptioncar[] Returns an array of Inscriptioncar objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('i')
    //            ->andWhere('i.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('i.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Inscriptioncar
    //    {
    //        return $this->createQueryBuilder('i')
    //            ->andWhere('i.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
    public function getListeInscription(array $criteria, $orderBy = null, $limit = null, $offset = null): array
    {
        $qb = $this->createQueryBuilder('n');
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
    public function findbyjournalligne($annee, $ligne, $mois, $ids): array
    {
        return $this->createQueryBuilder('i')
            ->where('i.anneescolaire = :annee')
            ->andWhere('i.lignecar = :ligne') 
            ->andWhere('i.mois = :mois') 
            ->andWhere('i.siteiua = :ids') 
            ->andWhere('i.enattentte = 1')
            ->andWhere('i.redoublant = 1')
            ->andWhere('i.deletedAt IS NULL')
            ->setParameter('annee', $annee)
            ->setParameter('ligne', $ligne)
            ->setParameter('mois', $mois)
            ->setParameter('ids', $ids)
            ->orderBy('i.nometud', 'ASC')
            ->addOrderBy('i.prenometud', 'ASC')
            ->getQuery()
            ->getResult();
    }
    public function findbyetudligne($annee, $mois, $ids): array
    {
        return $this->createQueryBuilder('i')
            ->select('i.lignecar AS ligne', 'COUNT(i.lignecar) AS nbrligne')
            ->where('i.anneescolaire = :annee')
            ->andWhere('i.mois = :mois') 
            ->andWhere('i.siteiua = :ids') 
            ->andWhere('i.enattentte = 1')
            ->andWhere('i.redoublant = 1')
            ->andWhere('i.deletedAt IS NULL')
            ->setParameter('annee', $annee)
            ->setParameter('mois', $mois)
            ->setParameter('ids', $ids)
            ->groupBy('i.lignecar')
            ->orderBy('i.nometud', 'ASC')
            ->addOrderBy('i.lignecar', 'ASC')
            ->getQuery()
            ->getResult();
    }
    public function findbysoldecarannee($annee,$ids): array
    {
        return $this->createQueryBuilder('i')
            ->where('i.anneescolaire = :annee')
            ->andWhere('i.siteiua = :ids')
            ->andWhere('i.enattentte = 1')
            ->andWhere('i.deletedAt IS NULL')
            ->setParameter('annee', $annee)
            ->setParameter('ids', $ids)
            ->orderBy('i.nometud', 'ASC')
            ->getQuery()
            ->getResult();
    }
   
}
