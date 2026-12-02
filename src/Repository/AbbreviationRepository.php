<?php

namespace App\Repository;

use App\Entity\Abbreviation;
use App\Entity\StudyArea;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\NonUniqueResultException;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;
use SortDirection;

/** @extends ServiceEntityRepository<Abbreviation> */
class AbbreviationRepository extends ServiceEntityRepository
{
  public function __construct(ManagerRegistry $registry)
  {
    parent::__construct($registry, Abbreviation::class);
  }

  /** @return Abbreviation[] */
  public function findForStudyArea(StudyArea $studyArea): mixed
  {
    return $this->findForStudyAreaQb($studyArea)
      ->getQuery()->getResult();
  }

  public function findForStudyAreaQb(StudyArea $studyArea): QueryBuilder
  {
    return $this->createQueryBuilder('a')
      ->where('a.studyArea = :studyArea')
      ->setParameter('studyArea', $studyArea)
      ->orderBy('a.abbreviation', SortDirection::Ascending);
  }

  /** @throws NonUniqueResultException */
  public function getCountForStudyArea(StudyArea $studyArea): mixed
  {
    return $this->createQueryBuilder('a')
      ->select('COUNT(a.id)')
      ->where('a.studyArea = :studyArea')
      ->setParameter('studyArea', $studyArea)
      ->getQuery()->getSingleScalarResult();
  }
}
