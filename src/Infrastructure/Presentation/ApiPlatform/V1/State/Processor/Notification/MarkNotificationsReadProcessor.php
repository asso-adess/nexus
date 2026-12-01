<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Notification;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\UseCase\Notification\MarkNotificationsRead\MarkNotificationsReadRequest;
use App\Application\UseCase\Notification\MarkNotificationsRead\MarkNotificationsReadUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Notification\InboxOutput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * Marks one notification ({id} in the URI) or all of them as read.
 *
 * @implements ProcessorInterface<mixed, InboxOutput>
 */
final readonly class MarkNotificationsReadProcessor implements ProcessorInterface
{
    public function __construct(
        private MarkNotificationsReadUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{id?: string} $uriVariables
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): InboxOutput
    {
        return InboxOutput::fromReadModel($this->useCase->execute(new MarkNotificationsReadRequest($this->currentUser->id(), $uriVariables['id'] ?? null))->readModel);
    }
}
