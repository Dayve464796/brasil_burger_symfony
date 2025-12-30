<?php

namespace App\Repository;

use App\Entity\Commande;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Commande>
 */
class CommandeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Commande::class);
    }

    //    /**
    //     * @return Commande[] Returns an array of Commande objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('c')
    //            ->andWhere('c.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('c.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Commande
    //    {
    //        return $this->createQueryBuilder('c')
    //            ->andWhere('c.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }

    public function countCommandesDuJour(): int
    {
        $debut = new \DateTime('today');
        $fin = new \DateTime('tomorrow');

        return (int) $this->createQueryBuilder('c')
            ->select('COUNT(c.id)')
            ->where('c.dateCommande >= :debut')
            ->andWhere('c.dateCommande < :fin')
            ->setParameter('debut', $debut)
            ->setParameter('fin', $fin)
            ->getQuery()
            ->getSingleScalarResult();
    }
    
    public function countCommandesAnnuleesDuJour(): int
    {
        $debut = new \DateTime('today');
        $fin = new \DateTime('tomorrow');

        return (int) $this->createQueryBuilder('c')
            ->select('COUNT(c.id)')
            ->where('c.etat = :etat')
            ->andWhere('c.dateCommande >= :debut')
            ->andWhere('c.dateCommande < :fin')
            ->setParameter('etat', 'annulée')
            ->setParameter('debut', $debut)
            ->setParameter('fin', $fin)
            ->getQuery()
            ->getSingleScalarResult();
    }

    
    public function recettesDuJour(): float
    {
        $debut = new \DateTime('today');
        $fin = new \DateTime('tomorrow');

        return (float) $this->createQueryBuilder('c')
            ->select('COALESCE(SUM(c.montantTotal), 0)')
            ->where('c.etat = :etat')
            ->andWhere('c.dateCommande >= :debut')
            ->andWhere('c.dateCommande < :fin')
            ->setParameter('etat', 'terminée')
            ->setParameter('debut', $debut)
            ->setParameter('fin', $fin)
            ->getQuery()
            ->getSingleScalarResult();
    }


}
