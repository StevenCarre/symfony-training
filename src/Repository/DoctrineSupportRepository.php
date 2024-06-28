<?php

namespace App\Repository;

use App\Entity\Support;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\DependencyInjection\Attribute\AsAlias;

#[AsAlias(SupportRepository::class)]
class DoctrineSupportRepository extends ServiceEntityRepository implements SupportRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Support::class);
    }

    public function tousLesSupports(): array
    {
        return parent::findAll();
    }

    public function rechercherParTerme(string $q)
    {
        return $this->createQueryBuilder("s")
            ->andWhere("s.nom LIKE :q OR s.description LIKE :q")
            ->setParameter("q","%".$q."%")
            ->getQuery()->getResult();
    }


    //    /**
    //     * @return Support[] Returns an array of Support objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('s')
    //            ->andWhere('s.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('s.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Support
    //    {
    //        return $this->createQueryBuilder('s')
    //            ->andWhere('s.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
