<?php

namespace App\Repository;

use App\Entity\Livre;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Livre>
 */
class LivreRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Livre::class);
    }

    // ... après le constructeur

    /**
     * @return Livre[]
     */
    public function searchLivres(array $criteria): array
    {
        $qb = $this->createQueryBuilder('l');

        // 1. Recherche q sur titre, auteur ou genre
        if (!empty($criteria['q'])) {
            $qb->andWhere(
                $qb->expr()->orX(
                    $qb->expr()->like('l.titre', ':q'),
                    $qb->expr()->like('l.auteur', ':q'),
                    $qb->expr()->like('l.genre', ':q')
                )
            )->setParameter('q', '%' . $criteria['q'] . '%');
        }

        // 2. Prix minimum
        if (!empty($criteria['minPrix'])) {
            $qb->andWhere('l.prix >= :minPrix')
                ->setParameter('minPrix', $criteria['minPrix']);
        }

        // 3. Disponible (on vérifie si la clé existe)
        if (isset($criteria['disponible']) && $criteria['disponible'] !== '') {
            $qb->andWhere('l.disponible = :disponible')
                ->setParameter('disponible', $criteria['disponible']);
        }

        // 4. Tri par prix ascendant
        $qb->orderBy('l.prix', 'ASC');

        return $qb->getQuery()->getResult();
    }
}