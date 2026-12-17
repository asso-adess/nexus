<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Repository;

use App\Domain\Entity\Attestation;
use App\Domain\Exception\Attestation\AttestationNotFoundException;
use App\Domain\Port\Repository\AttestationRepositoryInterface;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Attestation\VerificationCode;
use App\Domain\ValueObject\Structure\StructureId;
use Doctrine\ORM\EntityManagerInterface;

final readonly class DoctrineAttestationRepository implements AttestationRepositoryInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {}

    public function save(Attestation $attestation): void
    {
        $this->entityManager->persist($attestation);
        $this->entityManager->flush();
    }

    public function getByCode(VerificationCode $code): Attestation
    {
        return $this->entityManager->getRepository(Attestation::class)->findOneBy(['code' => $code]) ?? throw AttestationNotFoundException::withCode();
    }

    public function ofAccount(AccountId $accountId): array
    {
        return $this->entityManager->getRepository(Attestation::class)->findBy(['accountId' => $accountId], ['issuedAt' => 'DESC']);
    }

    public function ofStructure(StructureId $structureId): array
    {
        return $this->entityManager->getRepository(Attestation::class)->findBy(['structureId' => $structureId], ['issuedAt' => 'DESC']);
    }
}
