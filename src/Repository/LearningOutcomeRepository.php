<?php

namespace App\Repository;

use App\Entity\LearningOutcome;
use App\Entity\StudyArea;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\NonUniqueResultException;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;
use SortDirection;

use function array_walk;

/** @extends ServiceEntityRepository<LearningOutcome> */
class LearningOutcomeRepository extends ServiceEntityRepository
{
  public function __construct(ManagerRegistry $registry)
  {
    parent::__construct($registry, LearningOutcome::class);
  }

  /** @return LearningOutcome[] */
  public function findForStudyArea(StudyArea $studyArea): mixed
  {
    return $this->findForStudyAreaQb($studyArea)
      ->getQuery()->getResult();
  }

  /** @return LearningOutcome[] */
  public function findForStudyAreaOrderedByName(StudyArea $studyArea): mixed
  {
    return $this->findForStudyAreaQb($studyArea)
      ->orderBy('lo.name', SortDirection::Ascending)
      ->getQuery()->getResult();
  }

  public function findForStudyAreaQb(StudyArea $studyArea): QueryBuilder
  {
    return $this->createQueryBuilder('lo')
      ->where('lo.studyArea = :studyArea')
      ->setParameter('studyArea', $studyArea)
      ->orderBy('lo.number', SortDirection::Ascending);
  }

  /**
   * Find learning outcomes for a set of concepts.
   *
   * @return LearningOutcome[]
   */
  public function findForConcepts(array $concepts): mixed
  {
    return $this->createQueryBuilder('lo')
      ->distinct()
      ->leftJoin('lo.concepts', 'c')
      ->where('c IN (:concepts)')
      ->setParameter('concepts', $concepts)
      ->getQuery()->getResult();
  }

  /** @throws NonUniqueResultException */
  public function getCountForStudyArea(StudyArea $studyArea): mixed
  {
    return $this->createQueryBuilder('lo')
      ->select('COUNT(lo.id)')
      ->where('lo.studyArea = :studyArea')
      ->setParameter('studyArea', $studyArea)
      ->getQuery()->getSingleScalarResult();
  }

  /**
   * Find the concepts ids used in every learning outcome in the given study area.
   *
   * @return array<int, non-empty-list<int>>
   */
  public function findUsedConceptIdsForStudyArea(StudyArea $studyArea): array
  {
    $result = $this->findForStudyAreaQb($studyArea)
      ->innerJoin('lo.concepts', 'c')
      ->select('lo.id, c.id AS cid')
      ->getQuery()->getResult();

    $return = [];
    array_walk($result, static function (array $item) use (&$return): void {
      $return[$item['id']] ??= [];
      $return[$item['id']][] = $item['cid'];
    });

    return $return;
  }

  /**
   * Find the next unused learning outcome number in a study area.
   *
   * @throws NonUniqueResultException
   */
  public function findUnusedNumberInStudyArea(StudyArea $studyArea): int
  {
    $highestNumber = (int)$this->findForStudyAreaQb($studyArea)
      ->select('MAX(lo.number)')
      ->getQuery()->getSingleScalarResult();

    return ++$highestNumber;
  }

  /**
   * Find all learning outcomes in a study area which are currenlty not in use.
   *
   * @return LearningOutcome[]
   */
  public function findUnusedInStudyArea(StudyArea $studyArea): array
  {
    return $this->findForStudyAreaQb($studyArea)
      ->leftJoin('lo.concepts', 'c')
      ->having('COUNT(c.id) = 0')
      ->groupBy('lo.id')
      ->getQuery()->getResult();
  }
}
