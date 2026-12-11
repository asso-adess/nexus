<?php

declare(strict_types=1);

namespace App\Application\UseCase\Notification\GetInbox;

use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Port\Repository\NotificationRepositoryInterface;
use App\Domain\ReadModel\Notification\Inbox;
use App\Domain\ReadModel\Notification\NotificationDetails;

/**
 * @implements UseCaseInterface<GetInboxRequest, GetInboxResponse>
 */
final readonly class GetInboxUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private NotificationRepositoryInterface $notifications,
    ) {}

    /**
     * @param GetInboxRequest $request
     *
     * @throws ActionNotAllowedException
     */
    public function execute(UseCaseRequestInterface $request): GetInboxResponse
    {
        $accountId = $this->accessControl->actor($request->actorId)->id();

        return new GetInboxResponse(new Inbox(
            $this->notifications->countUnread($accountId),
            array_map(NotificationDetails::of(...), $this->notifications->ofAccount($accountId)),
        ));
    }
}
