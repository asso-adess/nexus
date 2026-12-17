<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Decision;

use App\Domain\Entity\Account;
use App\Domain\Entity\DecisionRecord;
use App\Domain\Entity\Structure;

final readonly class DecisionRecordDetails
{
    public function __construct(
        public string $id,
        public string $kind,
        public string $accountId,
        public string $accountName,
        public ?string $structureId,
        public ?string $structureCode,
        public ?string $previousValue,
        public ?string $newValue,
        public string $decidedBy,
        public string $decidedByName,
        public \DateTimeImmutable $decidedAt,
    ) {}

    public static function of(DecisionRecord $record, Account $account, ?Structure $structure, Account $decidedBy): self
    {
        return new self(
            $record->id()->value(),
            $record->kind()->value,
            $account->id()->value(),
            $account->displayName()->value(),
            $structure?->id()->value(),
            $structure?->code()->value(),
            $record->previousValue()?->value(),
            $record->newValue()?->value(),
            $decidedBy->id()->value(),
            $decidedBy->displayName()->value(),
            $record->decidedAt(),
        );
    }
}
