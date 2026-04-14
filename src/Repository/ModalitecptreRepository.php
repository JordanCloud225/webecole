<?php

namespace App\Repository;

use App\Entity\Modalitecptre;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Modalitecptre>
 */
class ModalitecptreRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Modalitecptre::class);
    }

    //    /**
    //     * @return Modalitecptre[] Returns an array of Modalitecptre objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('m')
    //            ->andWhere('m.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('m.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Modalitecptre
    //    {
    //        return $this->createQueryBuilder('m')
    //            ->andWhere('m.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
    public function getListeModalitecptre(array $criteria, $orderBy = null, $limit = null, $offset = null): array
    {
        $qb = $this->createQueryBuilder('m');
        $qb->where('m.deletedAt is NULL');

        if(array_key_exists('search', $criteria)){
            $qb->andWhere($qb->expr()->like('m.codemodalite',':search'))
                ->setParameter('search', '%' .$criteria['search']. '%');
            unset($criteria['search']);
        }
        $qb->orderBy('m.codemodalite', $orderBy);

        if(null !== $limit){
            $qb->setMaxResults($limit);
        }

        if(null !== $offset){
            $qb->setFirstResult($offset);
        }

        $result = $qb->getQuery()->getResult();

        return $result;
    }
    public function findbydeletedAt($ids): QueryBuilder
    {
        return $this->createQueryBuilder('m')
            ->andWhere('m.deletedAt is NULL')
            ->andWhere('m.siteiua = :ids')
            ->setParameter('ids', $ids)
            ->orderBy('m.codemodalite', 'ASC')
        ;   
    }
}
