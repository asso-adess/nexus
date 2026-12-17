<?php

declare(strict_types=1);

namespace App\Application\Service\Project;

use App\Application\Service\Security\AccessControl;
use App\Domain\Entity\Account;
use App\Domain\Entity\Project;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Project\ProjectNotFoundException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Port\Repository\ProjectRepositoryInterface;
use App\Domain\ValueObject\Habilitation\HabilitationRole;
use App\Domain\ValueObject\Project\ProjectId;

/**
 * Loads a project for an actor holding at least $role in its structure (projects are partitioned by structure).
 */
final readonly class ProjectAccess
{
    public function __construct(
        private ProjectRepositoryInterface $projects,
        private AccessControl $accessControl,
    ) {}

    /**
     * @throws ProjectNotFoundException
     * @throws ActionNotAllowedException
     */
    public function load(Account $actor, string $projectId, HabilitationRole $role = HabilitationRole::Member): Project
    {
        try {
            $project = $this->projects->get(ProjectId::make($projectId));
        } catch (InvalidValueException) {
            throw ProjectNotFoundException::withId($projectId);
        }
        $this->accessControl->require($actor, $project->structureId(), $role);

        return $project;
    }
}
