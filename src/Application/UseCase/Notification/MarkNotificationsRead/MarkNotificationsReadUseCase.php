<?php

declare(strict_types=1);

namespace App\Application\UseCase\Notification\MarkNotificationsRead;

use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Notification\NotificationNotFoundException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Repository\NotificationRepositoryInterface;
use App\Domain\ReadModel\Notification\Inbox;
use App\Domain\ReadModel\Notification\NotificationDetails;
use App\Domain\ValueObject\Notification\NotificationId;

/**
 * Marks one notification (or all when no id is given) of the member as read.
 * Another member's notification is reported as not found.
 *
 * @implements UseCaseInterface<MarkNotificationsReadRequest, MarkNotificationsReadResponse>
 */
final readonly class MarkNotificationsReadUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private NotificationRepositoryInterface $notifications,
        private ClockInterface $clock,
    ) {}

    /**
     * @param MarkNotificationsReadRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws NotificationNotFoundException
     */
    public function execute(UseCaseRequestInterface $request): MarkNotificationsReadResponse
    {
        $accountId = $this->accessControl->actor($request->actorId)->id();
        $now = $this->clock->now();
        if (null === $request->notificationId) {
            $targets = $this->notifications->unreadOf($accountId);
        } else {
            try {
                $notification = $this->notifications->get(NotificationId::make($request->notificationId));
            } catch (InvalidValueException) {
                throw NotificationNotFoundException::withId($request->notificationId);
            }
            if (!$notification->belongsTo($accountId)) {
                throw NotificationNotFoundException::withId($request->notificationId);
            }
            $targets = [$notification];
        }
        foreach ($targets as $notification) {
            $notification->markRead($now);
            $this->notifications->save($notification);
        }

        return new MarkNotificationsReadResponse(new Inbox(
            $this->notifications->countUnread($accountId),
            array_map(NotificationDetails::of(...), $this->notifications->ofAccount($accountId)),
        ));
    }
}
