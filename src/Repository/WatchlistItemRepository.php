<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\User;
use App\Entity\WatchlistItem;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<WatchlistItem>
 */
class WatchlistItemRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, WatchlistItem::class);
    }

    /**
     * @return WatchlistItem[]
     */
    public function findByUserWithMovie(User $user): array
    {
        return $this->createQueryBuilder('w')
            ->innerJoin('w.movie', 'm')
            ->addSelect('m')
            ->leftJoin('m.category', 'c')
            ->addSelect('c')
            ->andWhere('w.user = :user')
            ->setParameter('user', $user)
            ->orderBy('w.priority', 'DESC')
            ->addOrderBy('w.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }
}