<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Mission;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\UseCase\Mission\PublishMission\PublishMissionRequest;
use App\Application\UseCase\Mission\PublishMission\PublishMissionUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Mission\MissionOutput;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Mission\PublishMissionInput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProcessorInterface<PublishMissionInput, MissionOutput>
 */
final readonly class PublishMissionProcessor implements ProcessorInterface
{
    public function __construct(
        private PublishMissionUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{projectId?: string} $uriVariables
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): MissionOutput
    {
        return MissionOutput::fromReadModel($this->useCase->execute(new PublishMissionRequest($this->currentUser->id(), $uriVariables['projectId'] ?? '', $data->title, $data->description, $data->dueOn, $data->requiredSkill))->readModel);
    }
}
