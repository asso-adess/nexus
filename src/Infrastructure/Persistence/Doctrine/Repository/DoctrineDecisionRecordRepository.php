<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Repository;

use App\Domain\Entity\DecisionRecord;
use App\Domain\Port\Repository\DecisionRecordRepositoryInterface;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Structure\StructureId;
use Doctrine\ORM\EntityManagerInterface;

final readonly class DoctrineDecisionRecordRepository implements DecisionRecordRepositoryInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {}

    public function add(DecisionRecord $record): void
    {
        $this->entityManager->persist($record);
        $this->entityManager->flush();
    }

    public function ofStructure(StructureId $structureId): array
    {
        return $this->entityManager->getRepository(DecisionRecord::class)->findBy(['structureId' => $structureId], ['decidedAt' => 'DESC', 'id' => 'DESC']);
    }

    public function ofAccount(AccountId $accountId): array
    {
        return $this->entityManager->getRepository(DecisionRecord::class)->findBy(['accountId' => $accountId], ['decidedAt' => 'DESC', 'id' => 'DESC']);
    }
}
