<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Repository;

use App\Domain\Entity\ActivityLogEntry;
use App\Domain\Port\Repository\ActivityLogRepositoryInterface;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Contribution\ContributionId;
use Doctrine\ORM\EntityManagerInterface;

final readonly class DoctrineActivityLogRepository implements ActivityLogRepositoryInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {}

    public function save(ActivityLogEntry $entry): void
    {
        $this->entityManager->persist($entry);
        $this->entityManager->flush();
    }

    public function hasContribution(ContributionId $contributionId): bool
    {
        return null !== $this->entityManager->getRepository(ActivityLogEntry::class)->findOneBy(['contributionId' => $contributionId]);
    }

    public function ofAccount(AccountId $accountId): array
    {
        return $this->entityManager->getRepository(ActivityLogEntry::class)->findBy(['accountId' => $accountId], ['day' => 'DESC', 'createdAt' => 'DESC']);
    }
}
