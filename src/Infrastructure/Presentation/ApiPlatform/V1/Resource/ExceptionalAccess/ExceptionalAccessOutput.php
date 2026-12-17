<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\ExceptionalAccess;

use App\Domain\ReadModel\ExceptionalAccess\ExceptionalAccessDetails;

final readonly class ExceptionalAccessOutput
{
    /**
     * @param ?string      $decidedAs          the title under which it was decided: "mandate:<function>" or "delegation:<id>"
     * @param list<string> $uses               when the access was used, most recent first
     * @param bool         $authorityAvailable whether a competent authority able to decide exists for the structure today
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
        public string $requestedAt,
        public ?string $decidedBy,
        public ?string $decidedAt,
        public ?string $decidedAs,
        public ?string $endsAt,
        public ?string $revokedAt,
        public array $uses,
        public bool $authorityAvailable,
    ) {}

    public static function fromReadModel(ExceptionalAccessDetails $access): self
    {
        return new self(
            $access->id,
            $access->beneficiaryId,
            $access->beneficiaryName,
            $access->structureId,
            $access->structureName,
            $access->role,
            $access->justification,
            $access->hours,
            $access->status,
            $access->requestedAt->format(\DATE_ATOM),
            $access->decidedByName,
            $access->decidedAt?->format(\DATE_ATOM),
            $access->decidedAs,
            $access->endsAt?->format(\DATE_ATOM),
            $access->revokedAt?->format(\DATE_ATOM),
            array_map(static fn (\DateTimeImmutable $use): string => $use->format(\DATE_ATOM), $access->uses),
            $access->authorityAvailable,
        );
    }
}
