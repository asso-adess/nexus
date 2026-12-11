<?php

declare(strict_types=1);

namespace App\Domain\Port\Repository;

use App\Domain\Entity\Mission;
use App\Domain\Entity\Participation;
use App\Domain\Exception\Mission\AlreadyParticipatingException;
use App\Domain\Exception\Mission\MissionNotFoundException;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Mission\MissionId;
use App\Domain\ValueObject\Project\ProjectId;
use App\Domain\ValueObject\Shared\Day;

interface MissionRepositoryInterface
{
    public function save(Mission $mission): void;

    /**
     * @throws MissionNotFoundException
     */
    public function get(MissionId $id): Mission;

    /**
     * @return list<Mission>
     */
    public function ofProject(ProjectId $projectId): array;

    /**
     * Missions due between two days, both included.
     *
     * @return list<Mission>
     */
    public function dueBetween(Day $from, Day $to): array;

    /**
     * @throws AlreadyParticipatingException
     */
    public function saveParticipation(Participation $participation): void;

    public function findParticipation(MissionId $missionId, AccountId $accountId): ?Participation;

    /**
     * @return list<Participation>
     */
    public function participationsOf(MissionId $missionId): array;

    /**
     * The missions a member is assigned to.
     *
     * @return list<Mission>
     */
    public function assignedTo(AccountId $accountId): array;
}
