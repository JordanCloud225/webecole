<?php

namespace App\Repository;

use App\Entity\Modalite;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Modalite>
 */
class ModaliteRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Modalite::class);
    }
    
    public function getListeModalite(array $criteria, $orderBy = null, $limit = null, $offset = null): array
    {
        $qb = $this->createQueryBuilder('n');
        $qb->where('n.deletedAt is NULL')
            ->andWhere('n.siteiua = 1');

        if(array_key_exists('search', $criteria)){
            $qb->andWhere($qb->expr()->like('n.codemodalite',':search'))
                ->setParameter('search', '%' .$criteria['search']. '%');
            unset($criteria['search']);

        }
        $qb->orderBy('n.codemodalite', $orderBy);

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
    //     * @return Modalite[] Returns an array of Modalite objects
    //     */
        public function findModalite($value): array
        {
            return $this->createQueryBuilder('m')
                ->andWhere('m.periodedebut <= :valdate')
                ->andWhere('m.periodefin  >= :valdate')
                ->setParameter('valdate', $value)
                ->setMaxResults(1)
                ->getQuery()
                ->getResult()
            ;
        }

       public function findbydeletedAt($ids): ?QueryBuilder
       {
           return $this->createQueryBuilder('m')
           ->where('m.deletedAt IS NULL')
           ->andWhere('m.siteiua = :ids')
           ->setParameter('ids', $ids)
              ->orderBy('m.codemodalite', 'ASC')
           ;
       }
}
