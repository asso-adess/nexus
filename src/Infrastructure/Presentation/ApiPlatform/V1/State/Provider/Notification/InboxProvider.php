<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Notification;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Application\UseCase\Notification\GetInbox\GetInboxRequest;
use App\Application\UseCase\Notification\GetInbox\GetInboxUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Notification\InboxOutput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProviderInterface<InboxOutput>
 */
final readonly class InboxProvider implements ProviderInterface
{
    public function __construct(
        private GetInboxUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    public function provide(Operation $operation, array $uriVariables = [], array $context = []): InboxOutput
    {
        return InboxOutput::fromReadModel($this->useCase->execute(new GetInboxRequest($this->currentUser->id()))->readModel);
    }
}
