<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Mission;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Application\UseCase\Mission\GetMissionStaffing\GetMissionStaffingRequest;
use App\Application\UseCase\Mission\GetMissionStaffing\GetMissionStaffingUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Mission\MissionStaffingOutput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProviderInterface<MissionStaffingOutput>
 */
final readonly class MissionStaffingProvider implements ProviderInterface
{
    public function __construct(
        private GetMissionStaffingUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{id?: string} $uriVariables
     */
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): MissionStaffingOutput
    {
        return MissionStaffingOutput::fromReadModel($this->useCase->execute(new GetMissionStaffingRequest($this->currentUser->id(), $uriVariables['id'] ?? ''))->readModel);
    }
}
