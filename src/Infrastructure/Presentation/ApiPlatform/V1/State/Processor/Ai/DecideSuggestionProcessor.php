<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Ai;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\UseCase\Ai\DecideSuggestion\DecideSuggestionRequest;
use App\Application\UseCase\Ai\DecideSuggestion\DecideSuggestionUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Ai\DecideSuggestionInput;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Ai\SuggestionOutput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProcessorInterface<DecideSuggestionInput, SuggestionOutput>
 */
final readonly class DecideSuggestionProcessor implements ProcessorInterface
{
    public function __construct(
        private DecideSuggestionUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{id?: string} $uriVariables
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): SuggestionOutput
    {
        return SuggestionOutput::fromReadModel($this->useCase->execute(new DecideSuggestionRequest($this->currentUser->id(), $uriVariables['id'] ?? '', 'accept' === $data->decision))->readModel);
    }
}
