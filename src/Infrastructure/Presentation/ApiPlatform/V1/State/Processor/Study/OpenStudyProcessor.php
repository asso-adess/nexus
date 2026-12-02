<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Study;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\UseCase\Study\OpenStudy\OpenStudyRequest;
use App\Application\UseCase\Study\OpenStudy\OpenStudyUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Study\OpenStudyInput;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Study\StudyOutput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProcessorInterface<OpenStudyInput, StudyOutput>
 */
final readonly class OpenStudyProcessor implements ProcessorInterface
{
    public function __construct(
        private OpenStudyUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{structureId?: string} $uriVariables
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): StudyOutput
    {
        return StudyOutput::fromReadModel($this->useCase->execute(new OpenStudyRequest($this->currentUser->id(), $uriVariables['structureId'] ?? '', $data->title, $data->problem))->readModel);
    }
}
