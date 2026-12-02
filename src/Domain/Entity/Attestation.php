<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use App\Domain\Exception\InvalidValueException;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Attestation\AttestationId;
use App\Domain\ValueObject\Attestation\VerificationCode;
use App\Domain\ValueObject\Shared\Label;
use App\Domain\ValueObject\Shared\SlugList;
use App\Domain\ValueObject\Structure\StructureId;

/**
 * A volunteering attestation issued by a structure: a snapshot, at issue time, of the validated
 * time and verified skills of a member, checkable by anyone holding its verification code.
 */
final class Attestation
{
    /**
     * @throws InvalidValueException
     */
    public function __construct(
        private AttestationId $id,
        private VerificationCode $code,
        private AccountId $accountId,
        private StructureId $structureId,
        private Label $holderName,
        private Label $structureName,
        private int $validatedMinutes,
        private SlugList $verifiedSkills,
        private AccountId $issuedBy,
        private \DateTimeImmutable $issuedAt,
    ) {
        if ($validatedMinutes < 1) {
            throw new InvalidValueException('An attestation certifies at least one minute of validated volunteering.');
        }
    }

    public function id(): AttestationId
    {
        return $this->id;
    }

    public function code(): VerificationCode
    {
        return $this->code;
    }

    public function accountId(): AccountId
    {
        return $this->accountId;
    }

    public function structureId(): StructureId
    {
        return $this->structureId;
    }

    public function holderName(): Label
    {
        return $this->holderName;
    }

    public function structureName(): Label
    {
        return $this->structureName;
    }

    public function validatedMinutes(): int
    {
        return $this->validatedMinutes;
    }

    public function verifiedSkills(): SlugList
    {
        return $this->verifiedSkills;
    }

    public function issuedBy(): AccountId
    {
        return $this->issuedBy;
    }

    public function issuedAt(): \DateTimeImmutable
    {
        return $this->issuedAt;
    }
}
