<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Ai;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\UseCase\Ai\SuggestSummary\SuggestSummaryRequest;
use App\Application\UseCase\Ai\SuggestSummary\SuggestSummaryUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Ai\SuggestionOutput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProcessorInterface<mixed, SuggestionOutput>
 */
final readonly class SuggestSummaryProcessor implements ProcessorInterface
{
    public function __construct(
        private SuggestSummaryUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{id?: string} $uriVariables
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): SuggestionOutput
    {
        return SuggestionOutput::fromReadModel($this->useCase->execute(new SuggestSummaryRequest($this->currentUser->id(), $uriVariables['id'] ?? ''))->readModel);
    }
}
