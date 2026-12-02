<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Contribution;

use App\Domain\ReadModel\Mission\MissionDetails;

/**
 * A volunteer's contributions, the missions they can declare one for, and their validated time.
 */
final readonly class MyContributions
{
    /**
     * @param list<ContributionDetails> $contributions
     * @param list<MissionDetails>      $assignedMissions
     */
    public function __construct(
        public array $contributions,
        public array $assignedMissions,
        public int $validatedMinutes,
    ) {}
}
