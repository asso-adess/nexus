<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Decision;

use App\Domain\ReadModel\Decision\DecisionRecordDetails;

final readonly class DecisionRecordOutput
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
        public string $decidedAt,
    ) {}

    public static function fromReadModel(DecisionRecordDetails $record): self
    {
        return new self($record->id, $record->kind, $record->accountId, $record->accountName, $record->structureId, $record->structureCode, $record->previousValue, $record->newValue, $record->decidedBy, $record->decidedByName, $record->decidedAt->format(\DATE_ATOM));
    }
}
