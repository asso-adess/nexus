<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Study;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\UseCase\Study\WriteStudyAnalysis\WriteStudyAnalysisRequest;
use App\Application\UseCase\Study\WriteStudyAnalysis\WriteStudyAnalysisUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Study\WriteStudyAnalysisInput;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Study\StudyOutput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProcessorInterface<WriteStudyAnalysisInput, StudyOutput>
 */
final readonly class WriteStudyAnalysisProcessor implements ProcessorInterface
{
    public function __construct(
        private WriteStudyAnalysisUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{id?: string} $uriVariables
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): StudyOutput
    {
        return StudyOutput::fromReadModel($this->useCase->execute(new WriteStudyAnalysisRequest($this->currentUser->id(), $uriVariables['id'] ?? '', $data->analysis))->readModel);
    }
}
