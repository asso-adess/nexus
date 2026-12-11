<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Component;

use App\Application\UseCase\Notification\GetInbox\GetInboxRequest;
use App\Application\UseCase\Notification\GetInbox\GetInboxUseCase;
use App\Infrastructure\Security\Symfony\CurrentUser;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

/**
 * Navigation link to the notifications, with the unread count.
 */
#[AsTwigComponent]
final readonly class NotificationBell
{
    public function __construct(
        private GetInboxUseCase $inbox,
        private CurrentUser $currentUser,
    ) {}

    public function unread(): int
    {
        return $this->inbox->execute(new GetInboxRequest($this->currentUser->id()))->readModel->unread;
    }
}
