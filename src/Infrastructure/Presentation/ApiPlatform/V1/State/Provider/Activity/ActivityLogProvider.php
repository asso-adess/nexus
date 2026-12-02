<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Activity;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Application\UseCase\Activity\GetActivityLog\GetActivityLogRequest;
use App\Application\UseCase\Activity\GetActivityLog\GetActivityLogUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Activity\ActivityLogOutput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProviderInterface<ActivityLogOutput>
 */
final readonly class ActivityLogProvider implements ProviderInterface
{
    public function __construct(
        private GetActivityLogUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    public function provide(Operation $operation, array $uriVariables = [], array $context = []): ActivityLogOutput
    {
        return ActivityLogOutput::fromReadModel($this->useCase->execute(new GetActivityLogRequest($this->currentUser->id()))->readModel);
    }
}
