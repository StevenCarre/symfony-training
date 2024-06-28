<?php

namespace App\Repository;

use App\Entity\Groupe;
use App\Entity\Participation;
use App\Entity\Seance;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\Query\ResultSetMappingBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Seance>
 */
class SeanceRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Seance::class);
    }

    public function findProchainesPourGroupe(Groupe $groupe)
    {
//        return $this->createQueryBuilder('s')->select("s")
//            ->leftJoin("s.participations","p")
//            ->select('s','p')
//            ->andWhere('s.groupe= :groupe')
//            ->andWhere('s.debut >= :now')
//            ->setParameter('now', new \DateTimeImmutable())
//            ->setParameter('groupe', $groupe)
//            ->orderBy('s.debut', 'ASC')
//            ->getQuery()
//            ->getResult();
            $sql = "
                SELECT
                    s.id,s.debut,
                    s.groupe_id ,
                    p.id as participation_id,
                    p.adherent_id,
                    p.statut, p.seance_id
                FROM
                    seance s LEFT JOIN participation p ON p.seance_id=s.id
                WHERE s.debut >= NOW()
                AND s.groupe_id = ?
                ORDER BY s.debut
            ";
            $rsm = new ResultSetMappingBuilder($this->getEntityManager());

            $rsm->addRootEntityFromClassMetadata(Seance::class, 's');

            $rsm->addJoinedEntityFromClassMetadata(
                Participation::class,
                'p',
                's',
                'participations',
                ['id'=>'participation_id']
            );

            $query = $this->getEntityManager()->createNativeQuery($sql, $rsm);
            $query->setParameter(1, $groupe->getId());


            return $query->getResult();
    }


//    /**
//     * @return Seance[] Returns an array of Seance objects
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

//    public function findOneBySomeField($value): ?Seance
//    {
//        return $this->createQueryBuilder('s')
//            ->andWhere('s.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
