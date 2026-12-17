<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Study;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\UseCase\Study\MoveStudy\MoveStudyRequest;
use App\Application\UseCase\Study\MoveStudy\MoveStudyUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Study\MoveStudyInput;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Study\StudyOutput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProcessorInterface<MoveStudyInput, StudyOutput>
 */
final readonly class MoveStudyProcessor implements ProcessorInterface
{
    public function __construct(
        private MoveStudyUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{id?: string} $uriVariables
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): StudyOutput
    {
        return StudyOutput::fromReadModel($this->useCase->execute(new MoveStudyRequest($this->currentUser->id(), $uriVariables['id'] ?? '', $data->transition))->readModel);
    }
}
