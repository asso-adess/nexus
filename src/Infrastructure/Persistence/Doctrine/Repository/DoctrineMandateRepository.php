<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Repository;

use App\Domain\Entity\Delegation;
use App\Domain\Entity\Mandate;
use App\Domain\Exception\Mandate\DelegationNotFoundException;
use App\Domain\Exception\Mandate\MandateNotFoundException;
use App\Domain\Port\Repository\MandateRepositoryInterface;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Mandate\DelegationId;
use App\Domain\ValueObject\Mandate\MandateId;
use App\Domain\ValueObject\Structure\StructureId;
use Doctrine\ORM\EntityManagerInterface;

final readonly class DoctrineMandateRepository implements MandateRepositoryInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {}

    public function save(Mandate $mandate): void
    {
        $this->entityManager->persist($mandate);
        $this->entityManager->flush();
    }

    public function get(MandateId $id): Mandate
    {
        return $this->entityManager->find(Mandate::class, $id->value()) ?? throw MandateNotFoundException::withId($id->value());
    }

    public function ofStructure(StructureId $structureId): array
    {
        return $this->entityManager->getRepository(Mandate::class)->findBy(['structureId' => $structureId], ['recordedAt' => 'DESC', 'id' => 'DESC']);
    }

    public function ofAccount(AccountId $accountId): array
    {
        return $this->entityManager->getRepository(Mandate::class)->findBy(['accountId' => $accountId], ['recordedAt' => 'DESC', 'id' => 'DESC']);
    }

    public function saveDelegation(Delegation $delegation): void
    {
        $this->entityManager->persist($delegation);
        $this->entityManager->flush();
    }

    public function getDelegation(DelegationId $id): Delegation
    {
        return $this->entityManager->find(Delegation::class, $id->value()) ?? throw DelegationNotFoundException::withId($id->value());
    }

    public function delegationsOfStructure(StructureId $structureId): array
    {
        return $this->entityManager->getRepository(Delegation::class)->findBy(['structureId' => $structureId], ['grantedAt' => 'DESC', 'id' => 'DESC']);
    }

    public function delegationsTo(AccountId $delegateId): array
    {
        return $this->entityManager->getRepository(Delegation::class)->findBy(['delegateId' => $delegateId], ['grantedAt' => 'DESC', 'id' => 'DESC']);
    }
}
