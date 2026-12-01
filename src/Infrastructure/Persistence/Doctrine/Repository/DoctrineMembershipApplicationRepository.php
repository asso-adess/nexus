<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Repository;

use App\Domain\Entity\MembershipApplication;
use App\Domain\Exception\Membership\MembershipApplicationNotFoundException;
use App\Domain\Port\Repository\MembershipApplicationRepositoryInterface;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Membership\ApplicationStatus;
use App\Domain\ValueObject\Membership\MembershipApplicationId;
use App\Domain\ValueObject\Structure\StructureId;
use Doctrine\ORM\EntityManagerInterface;

final readonly class DoctrineMembershipApplicationRepository implements MembershipApplicationRepositoryInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {}

    public function save(MembershipApplication $application): void
    {
        $this->entityManager->persist($application);
        $this->entityManager->flush();
    }

    public function get(MembershipApplicationId $id): MembershipApplication
    {
        return $this->entityManager->find(MembershipApplication::class, $id->value()) ?? throw MembershipApplicationNotFoundException::withId($id->value());
    }

    public function findPending(AccountId $accountId, StructureId $structureId): ?MembershipApplication
    {
        return $this->entityManager->getRepository(MembershipApplication::class)->findOneBy(['accountId' => $accountId, 'structureId' => $structureId, 'status' => ApplicationStatus::Pending]);
    }

    public function ofStructure(StructureId $structureId, ?ApplicationStatus $status = null): array
    {
        $criteria = ['structureId' => $structureId];
        if (null !== $status) {
            $criteria['status'] = $status;
        }

        return $this->entityManager->getRepository(MembershipApplication::class)->findBy($criteria, ['createdAt' => 'ASC']);
    }
}
