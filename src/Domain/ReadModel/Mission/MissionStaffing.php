<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Mission;

/**
 * A mission seen by its coordinators: who applied or is assigned, and who could be (verified holders of the required skill).
 */
final readonly class MissionStaffing
{
    /**
     * @param list<Volunteer> $participants
     * @param list<Volunteer> $suggestions
     */
    public function __construct(
        public MissionDetails $mission,
        public array $participants,
        public array $suggestions,
    ) {}
}
