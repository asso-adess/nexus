<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Repository;

use App\Domain\Entity\Habilitation;
use App\Domain\Exception\Habilitation\HabilitationNotFoundException;
use App\Domain\Port\Repository\HabilitationRepositoryInterface;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Habilitation\HabilitationId;
use App\Domain\ValueObject\Habilitation\HabilitationRole;
use App\Domain\ValueObject\Structure\StructureId;
use Doctrine\ORM\EntityManagerInterface;

final readonly class DoctrineHabilitationRepository implements HabilitationRepositoryInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {}

    public function save(Habilitation $habilitation): void
    {
        $this->entityManager->persist($habilitation);
        $this->entityManager->flush();
    }

    public function remove(Habilitation $habilitation): void
    {
        $this->entityManager->remove($habilitation);
        $this->entityManager->flush();
    }

    public function get(HabilitationId $id): Habilitation
    {
        return $this->entityManager->find(Habilitation::class, $id->value()) ?? throw HabilitationNotFoundException::withId($id->value());
    }

    public function find(AccountId $accountId, StructureId $structureId): ?Habilitation
    {
        return $this->entityManager->getRepository(Habilitation::class)->findOneBy(['accountId' => $accountId, 'structureId' => $structureId]);
    }

    public function ofStructure(StructureId $structureId): array
    {
        return $this->entityManager->getRepository(Habilitation::class)->findBy(['structureId' => $structureId], ['grantedAt' => 'ASC']);
    }

    public function ofAccount(AccountId $accountId): array
    {
        return $this->entityManager->getRepository(Habilitation::class)->findBy(['accountId' => $accountId], ['grantedAt' => 'ASC']);
    }

    public function accountsWithRole(StructureId $structureId, HabilitationRole $role): array
    {
        $accounts = [];
        foreach ($this->ofStructure($structureId) as $habilitation) {
            if ($habilitation->role()->includes($role)) {
                $accounts[] = $habilitation->accountId();
            }
        }

        return $accounts;
    }
}
