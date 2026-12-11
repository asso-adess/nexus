<?php

declare(strict_types=1);

namespace App\Application\Service\Mission;

use App\Application\Service\Security\AccessControl;
use App\Domain\Entity\Account;
use App\Domain\Entity\Mission;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Mission\MissionNotFoundException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Port\Repository\MissionRepositoryInterface;
use App\Domain\ValueObject\Habilitation\HabilitationRole;
use App\Domain\ValueObject\Mission\MissionId;

/**
 * Loads a mission for an actor holding at least $role in the structure of its project.
 */
final readonly class MissionAccess
{
    public function __construct(
        private MissionRepositoryInterface $missions,
        private AccessControl $accessControl,
    ) {}

    /**
     * @throws MissionNotFoundException
     * @throws ActionNotAllowedException
     */
    public function load(Account $actor, string $missionId, HabilitationRole $role = HabilitationRole::Member): Mission
    {
        try {
            $mission = $this->missions->get(MissionId::make($missionId));
        } catch (InvalidValueException) {
            throw MissionNotFoundException::withId($missionId);
        }
        $this->accessControl->require($actor, $mission->structureId(), $role);

        return $mission;
    }
}
