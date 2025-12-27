<?php
// src/Repository/CourseRepository.php
namespace App\Repository;

use App\Entity\Course;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class CourseRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Course::class);
    }

    /**
     * Recherche les cours publiés par mots-clés (titre + description).
     */
   public function searchPublishedByKeyword(?string $keyword): array
{
    $qb = $this->createQueryBuilder('c')
        ->andWhere('c.isPublished = :published')
        ->setParameter('published', true)
        ->orderBy('c.id', 'DESC'); // <-- AVANT: createdAt

    if ($keyword) {
        $qb
            ->andWhere('LOWER(c.title) LIKE :kw OR LOWER(c.description) LIKE :kw')
            ->setParameter('kw', '%' . mb_strtolower($keyword) . '%');
    }

    return $qb->getQuery()->getResult();
}


}
