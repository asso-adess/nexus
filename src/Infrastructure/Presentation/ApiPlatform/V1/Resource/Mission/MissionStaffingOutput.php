<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Mission;

use App\Domain\ReadModel\Mission\MissionStaffing;
use App\Domain\ReadModel\Mission\Volunteer;

final readonly class MissionStaffingOutput
{
    /**
     * @param list<array{accountId: string, name: string, status: ?string}> $participants
     * @param list<array{accountId: string, name: string, status: ?string}> $suggestions
     */
    public function __construct(
        public MissionOutput $mission,
        public array $participants,
        public array $suggestions,
    ) {}

    public static function fromReadModel(MissionStaffing $staffing): self
    {
        $volunteer = static fn (Volunteer $volunteer): array => ['accountId' => $volunteer->accountId, 'name' => $volunteer->name, 'status' => $volunteer->status];

        return new self(MissionOutput::fromReadModel($staffing->mission), array_map($volunteer, $staffing->participants), array_map($volunteer, $staffing->suggestions));
    }
}
