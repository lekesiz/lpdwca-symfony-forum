<?php

namespace App\Repository;

use App\Entity\Category;
use App\Entity\Topic;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class TopicRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Topic::class);
    }

    public function findByCategory(Category $category): array
    {
        return $this->createQueryBuilder('t')
            ->andWhere('t.category = :cat')
            ->setParameter('cat', $category)
            ->orderBy('t.isPinned', 'DESC')
            ->addOrderBy('t.updatedAt', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
