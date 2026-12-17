<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\ExceptionalAccess;

use App\Domain\Entity\Account;
use App\Domain\Entity\ExceptionalAccess;
use App\Domain\Entity\Structure;

final readonly class ExceptionalAccessDetails
{
    /**
     * @param ?string                  $decidedAs          the title under which it was decided: "mandate:<function>" or "delegation:<id>"
     * @param list<\DateTimeImmutable> $uses               when the access was used, most recent first
     * @param bool                     $authorityAvailable whether a competent authority able to decide exists for the structure today; without one, a request stays suspended
     */
    public function __construct(
        public string $id,
        public string $beneficiaryId,
        public string $beneficiaryName,
        public string $structureId,
        public string $structureName,
        public string $role,
        public string $justification,
        public int $hours,
        public string $status,
        public \DateTimeImmutable $requestedAt,
        public ?string $decidedByName,
        public ?\DateTimeImmutable $decidedAt,
        public ?string $decidedAs,
        public ?\DateTimeImmutable $endsAt,
        public ?\DateTimeImmutable $revokedAt,
        public array $uses,
        public bool $authorityAvailable,
    ) {}

    /**
     * @param list<\DateTimeImmutable> $uses
     */
    public static function of(ExceptionalAccess $access, Account $beneficiary, Structure $structure, ?Account $decidedBy, array $uses, \DateTimeImmutable $now, bool $authorityAvailable): self
    {
        return new self(
            $access->id()->value(),
            $beneficiary->id()->value(),
            $beneficiary->displayName()->value(),
            $structure->id()->value(),
            $structure->name()->value(),
            $access->role()->value,
            $access->justification()->value(),
            $access->hours(),
            $access->statusAt($now),
            $access->requestedAt(),
            $decidedBy?->displayName()->value(),
            $access->decidedAt(),
            $access->decidedAs()?->value(),
            $access->endsAt(),
            $access->revokedAt(),
            $uses,
            $authorityAvailable,
        );
    }
}
