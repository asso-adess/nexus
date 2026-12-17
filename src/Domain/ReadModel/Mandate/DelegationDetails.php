<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Mandate;

use App\Domain\Entity\Account;
use App\Domain\Entity\Delegation;
use App\Domain\Entity\Structure;

final readonly class DelegationDetails
{
    /**
     * @param string $status revoked, expired, upcoming, in_force, or lapsed when the mandate it comes from no longer gives the power
     */
    public function __construct(
        public string $id,
        public string $structureId,
        public string $structureName,
        public string $mandateId,
        public string $delegatorId,
        public string $delegatorName,
        public string $delegateId,
        public string $delegateName,
        public string $power,
        public string $object,
        public string $reference,
        public string $startsOn,
        public string $endsOn,
        public string $status,
        public \DateTimeImmutable $grantedAt,
        public ?\DateTimeImmutable $revokedAt,
    ) {}

    public static function of(Delegation $delegation, Account $delegator, Account $delegate, Structure $structure, string $status): self
    {
        return new self(
            $delegation->id()->value(),
            $delegation->structureId()->value(),
            $structure->name()->value(),
            $delegation->mandateId()->value(),
            $delegator->id()->value(),
            $delegator->displayName()->value(),
            $delegate->id()->value(),
            $delegate->displayName()->value(),
            $delegation->power()->value,
            $delegation->object()->value(),
            $delegation->reference()->value(),
            $delegation->startsOn()->value(),
            $delegation->endsOn()->value(),
            $status,
            $delegation->grantedAt(),
            $delegation->revokedAt(),
        );
    }
}
