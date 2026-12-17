<?php

declare(strict_types=1);

namespace App\Application\UseCase\Activity\GetActivityLog;

use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Entity\ActivityLogEntry;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Port\Repository\ActivityLogRepositoryInterface;
use App\Domain\ReadModel\Activity\ActivityLog;
use App\Domain\ReadModel\Activity\ActivityLogEntryDetails;

/**
 * The member's activity log and their validated time (personal entries are not counted).
 *
 * @implements UseCaseInterface<GetActivityLogRequest, GetActivityLogResponse>
 */
final readonly class GetActivityLogUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private ActivityLogRepositoryInterface $activityLog,
    ) {}

    /**
     * @param GetActivityLogRequest $request
     *
     * @throws ActionNotAllowedException
     */
    public function execute(UseCaseRequestInterface $request): GetActivityLogResponse
    {
        $entries = $this->activityLog->ofAccount($this->accessControl->actor($request->actorId)->id());

        return new GetActivityLogResponse(new ActivityLog(
            array_map(ActivityLogEntryDetails::of(...), $entries),
            array_sum(array_map(static fn (ActivityLogEntry $entry): int => $entry->isValidated() ? ($entry->duration()?->minutes() ?? 0) : 0, $entries)),
        ));
    }
}
