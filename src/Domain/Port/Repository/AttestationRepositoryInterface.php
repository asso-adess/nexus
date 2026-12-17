<?php

declare(strict_types=1);

namespace App\Domain\Port\Repository;

use App\Domain\Entity\Attestation;
use App\Domain\Exception\Attestation\AttestationNotFoundException;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Attestation\VerificationCode;
use App\Domain\ValueObject\Structure\StructureId;

interface AttestationRepositoryInterface
{
    public function save(Attestation $attestation): void;

    /**
     * @throws AttestationNotFoundException
     */
    public function getByCode(VerificationCode $code): Attestation;

    /**
     * @return list<Attestation>
     */
    public function ofAccount(AccountId $accountId): array;

    /**
     * @return list<Attestation>
     */
    public function ofStructure(StructureId $structureId): array;
}
