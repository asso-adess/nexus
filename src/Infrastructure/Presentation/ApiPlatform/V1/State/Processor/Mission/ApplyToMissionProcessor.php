<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Mission;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\UseCase\Mission\ApplyToMission\ApplyToMissionRequest;
use App\Application\UseCase\Mission\ApplyToMission\ApplyToMissionUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Mission\ParticipationOutput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProcessorInterface<mixed, ParticipationOutput>
 */
final readonly class ApplyToMissionProcessor implements ProcessorInterface
{
    public function __construct(
        private ApplyToMissionUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{id?: string} $uriVariables
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): ParticipationOutput
    {
        return ParticipationOutput::fromReadModel($this->useCase->execute(new ApplyToMissionRequest($this->currentUser->id(), $uriVariables['id'] ?? ''))->readModel);
    }
}
