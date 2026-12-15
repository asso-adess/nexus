<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Mandate;

use App\Domain\Entity\Account;
use App\Domain\Entity\Mandate;
use App\Domain\Entity\Structure;

final readonly class MandateDetails
{
    /**
     * @param bool $accountActive false when the holder's account is suspended: the mandate is kept, and its rights are exercised outside the platform
     */
    public function __construct(
        public string $id,
        public string $accountId,
        public string $accountName,
        public bool $accountActive,
        public string $structureId,
        public string $structureName,
        public string $function,
        public bool $statutory,
        public string $basis,
        public string $designationReference,
        public string $startsOn,
        public ?string $endsOn,
        public bool $signingPower,
        public string $status,
        public ?string $endReference,
        public \DateTimeImmutable $recordedAt,
        public ?\DateTimeImmutable $endedAt,
    ) {}

    public static function of(Mandate $mandate, Account $holder, Structure $structure, \DateTimeImmutable $now): self
    {
        return new self(
            $mandate->id()->value(),
            $holder->id()->value(),
            $holder->displayName()->value(),
            $holder->isActive(),
            $mandate->structureId()->value(),
            $structure->name()->value(),
            $mandate->function()->value,
            $mandate->function()->isStatutory(),
            $mandate->basis()->value,
            $mandate->designationReference()->value(),
            $mandate->startsOn()->value(),
            $mandate->endsOn()?->value(),
            $mandate->hasSigningPower(),
            $mandate->statusAt($now),
            $mandate->endReference()?->value(),
            $mandate->recordedAt(),
            $mandate->endedAt(),
        );
    }
}
