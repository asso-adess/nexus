<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Study;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\UseCase\Study\PublishStudy\PublishStudyRequest;
use App\Application\UseCase\Study\PublishStudy\PublishStudyUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Study\PublishStudyInput;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Study\StudyOutput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProcessorInterface<PublishStudyInput, StudyOutput>
 */
final readonly class PublishStudyProcessor implements ProcessorInterface
{
    public function __construct(
        private PublishStudyUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{id?: string} $uriVariables
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): StudyOutput
    {
        return StudyOutput::fromReadModel($this->useCase->execute(new PublishStudyRequest($this->currentUser->id(), $uriVariables['id'] ?? '', $data->level))->readModel);
    }
}
