<?php

namespace App\Repository;

use App\Entity\Groupclass;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Groupclass>
 */
class GroupclassRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Groupclass::class);
    }

    public function getListeGroupclass(array $criteria, $orderBy = null, $limit = null, $offset = null): array
    {
        $qb = $this->createQueryBuilder('g');
        $qb->where('g.deletedAt is NULL')
            -> andWhere('g.siteiua = 1');

        if(array_key_exists('search', $criteria)){
            $qb->andWhere($qb->expr()->like('g.codegrclass',':search'))
                ->setParameter('search', '%' .$criteria['search']. '%');
            unset($criteria['search']);

        }
        $qb->orderBy('g.codegrclass', $orderBy);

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
    //     * @return Groupclass[] Returns an array of Groupclass objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('g')
    //            ->andWhere('g.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('g.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

       public function findbydeletedAt($ids): ?QueryBuilder
       {
           return $this->createQueryBuilder('g')
           ->where('g.siteiua = :ids')
           ->andWhere('g.deletedAt IS NULL')
           ->setParameter('ids', $ids)
            ->orderBy('g.codegrclass','ASC')
           ;
       }
}
