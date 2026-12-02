<?php

declare(strict_types=1);

namespace App\Application\UseCase\Project\GetProject;

use App\Application\Service\Project\ProjectAccess;
use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Exception\Project\ProjectNotFoundException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\ReadModel\Project\ProjectDetails;

/**
 * A project, for the members of its structure.
 *
 * @implements UseCaseInterface<GetProjectRequest, GetProjectResponse>
 */
final readonly class GetProjectUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private ProjectAccess $projectAccess,
    ) {}

    /**
     * @param GetProjectRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws ProjectNotFoundException
     */
    public function execute(UseCaseRequestInterface $request): GetProjectResponse
    {
        return new GetProjectResponse(ProjectDetails::of($this->projectAccess->load($this->accessControl->actor($request->actorId), $request->projectId)));
    }
}
