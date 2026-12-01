<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Admin;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Application\UseCase\Admin\GetDashboard\GetDashboardRequest;
use App\Application\UseCase\Admin\GetDashboard\GetDashboardUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Admin\DashboardOutput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProviderInterface<DashboardOutput>
 */
final readonly class DashboardProvider implements ProviderInterface
{
    public function __construct(
        private GetDashboardUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    public function provide(Operation $operation, array $uriVariables = [], array $context = []): DashboardOutput
    {
        return DashboardOutput::fromReadModel($this->useCase->execute(new GetDashboardRequest($this->currentUser->id()))->readModel);
    }
}
