<?php

declare(strict_types=1);

namespace App\Application\UseCase\Study\GetStudy;

use App\Application\Service\Security\AccessControl;
use App\Application\Service\Study\StudyAccess;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Exception\Account\AccountNotFoundException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Exception\Study\StudyNotFoundException;

/**
 * A study, for the members of its structure.
 *
 * @implements UseCaseInterface<GetStudyRequest, GetStudyResponse>
 */
final readonly class GetStudyUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private StudyAccess $studyAccess,
    ) {}

    /**
     * @param GetStudyRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws StudyNotFoundException
     * @throws AccountNotFoundException
     */
    public function execute(UseCaseRequestInterface $request): GetStudyResponse
    {
        $actor = $this->accessControl->actor($request->actorId);

        return new GetStudyResponse($this->studyAccess->present($actor, $this->studyAccess->load($actor, $request->studyId)));
    }
}
