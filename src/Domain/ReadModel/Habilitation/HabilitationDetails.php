<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Habilitation;

use App\Domain\Entity\Account;
use App\Domain\Entity\Habilitation;
use App\Domain\Entity\Structure;

final readonly class HabilitationDetails
{
    public function __construct(
        public string $id,
        public string $accountId,
        public string $accountName,
        public string $structureId,
        public string $structureCode,
        public string $structureName,
        public string $role,
        public \DateTimeImmutable $grantedAt,
    ) {}

    public static function of(Habilitation $habilitation, Account $account, Structure $structure): self
    {
        return new self(
            $habilitation->id()->value(),
            $account->id()->value(),
            $account->displayName()->value(),
            $structure->id()->value(),
            $structure->code()->value(),
            $structure->name()->value(),
            $habilitation->role()->value,
            $habilitation->grantedAt(),
        );
    }
}
