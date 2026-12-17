<?php

declare(strict_types=1);

namespace App\Application\UseCase\Notification\Notify;

use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Entity\Notification;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Identity\IdGeneratorInterface;
use App\Domain\Port\Repository\NotificationRepositoryInterface;
use App\Domain\ReadModel\Notification\NotificationDetails;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Notification\NotificationId;
use App\Domain\ValueObject\Notification\NotificationType;

/**
 * Internal: sends an in-app notification to a member (called by event listeners and scheduled commands).
 *
 * @implements UseCaseInterface<NotifyRequest, NotifyResponse>
 */
final readonly class NotifyUseCase implements UseCaseInterface
{
    public function __construct(
        private NotificationRepositoryInterface $notifications,
        private IdGeneratorInterface $idGenerator,
        private ClockInterface $clock,
    ) {}

    /**
     * @param NotifyRequest $request
     *
     * @throws InvalidValueException
     */
    public function execute(UseCaseRequestInterface $request): NotifyResponse
    {
        $type = NotificationType::tryFrom($request->type) ?? throw new InvalidValueException('Unknown notification type.');
        $notification = new Notification(NotificationId::make($this->idGenerator->generate()), AccountId::make($request->accountId), $type, $request->subject, $this->clock->now());
        $this->notifications->save($notification);

        return new NotifyResponse(NotificationDetails::of($notification));
    }
}
