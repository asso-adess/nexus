<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Repository;

use App\Domain\Entity\Contribution;
use App\Domain\Exception\Contribution\ContributionNotFoundException;
use App\Domain\Port\Repository\ContributionRepositoryInterface;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Contribution\ContributionId;
use App\Domain\ValueObject\Contribution\ContributionStatus;
use App\Domain\ValueObject\Structure\StructureId;
use Doctrine\ORM\EntityManagerInterface;

final readonly class DoctrineContributionRepository implements ContributionRepositoryInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {}

    public function save(Contribution $contribution): void
    {
        $this->entityManager->persist($contribution);
        $this->entityManager->flush();
    }

    public function get(ContributionId $id): Contribution
    {
        return $this->entityManager->find(Contribution::class, $id->value()) ?? throw ContributionNotFoundException::withId($id->value());
    }

    public function ofAccount(AccountId $accountId, ?ContributionStatus $status = null): array
    {
        $criteria = ['accountId' => $accountId];
        if (null !== $status) {
            $criteria['status'] = $status;
        }

        return $this->entityManager->getRepository(Contribution::class)->findBy($criteria, ['declaredAt' => 'DESC']);
    }

    public function ofStructure(StructureId $structureId, ContributionStatus $status): array
    {
        return $this->entityManager->getRepository(Contribution::class)->findBy(['structureId' => $structureId, 'status' => $status], ['declaredAt' => 'ASC']);
    }
}
