<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Repository;

use App\Domain\Entity\AiBudget;
use App\Domain\Entity\AiUsage;
use App\Domain\Port\Repository\AiUsageRepositoryInterface;
use App\Domain\ValueObject\Structure\StructureId;
use Doctrine\ORM\EntityManagerInterface;

final readonly class DoctrineAiUsageRepository implements AiUsageRepositoryInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {}

    public function saveBudget(AiBudget $budget): void
    {
        $this->entityManager->persist($budget);
        $this->entityManager->flush();
    }

    public function findBudget(StructureId $structureId): ?AiBudget
    {
        return $this->entityManager->find(AiBudget::class, $structureId->value());
    }

    public function log(AiUsage $usage): void
    {
        $this->entityManager->persist($usage);
        $this->entityManager->flush();
    }

    public function unitsUsed(StructureId $structureId, \DateTimeImmutable $from, \DateTimeImmutable $to): int
    {
        $sum = $this->entityManager->createQueryBuilder()
            ->select('COALESCE(SUM(u.units), 0)')
            ->from(AiUsage::class, 'u')
            ->where('u.structureId = :structure')
            ->andWhere('u.createdAt >= :from')
            ->andWhere('u.createdAt < :to')
            ->setParameter('structure', $structureId->value())
            ->setParameter('from', $from, 'datetime_immutable')
            ->setParameter('to', $to, 'datetime_immutable')
            ->getQuery()
            ->getSingleScalarResult();

        return is_numeric($sum) ? (int) $sum : 0;
    }

    public function logOf(StructureId $structureId, int $limit = 100): array
    {
        return $this->entityManager->getRepository(AiUsage::class)->findBy(['structureId' => $structureId], ['createdAt' => 'DESC'], $limit);
    }
}
