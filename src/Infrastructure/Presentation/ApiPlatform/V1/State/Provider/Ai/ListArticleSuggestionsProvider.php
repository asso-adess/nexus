<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Ai;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Application\UseCase\Ai\ListArticleSuggestions\ListArticleSuggestionsRequest;
use App\Application\UseCase\Ai\ListArticleSuggestions\ListArticleSuggestionsUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Ai\SuggestionOutput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProviderInterface<SuggestionOutput>
 */
final readonly class ListArticleSuggestionsProvider implements ProviderInterface
{
    public function __construct(
        private ListArticleSuggestionsUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{id?: string} $uriVariables
     *
     * @return list<SuggestionOutput>
     */
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): array
    {
        return array_map(SuggestionOutput::fromReadModel(...), $this->useCase->execute(new ListArticleSuggestionsRequest($this->currentUser->id(), $uriVariables['id'] ?? ''))->readModel);
    }
}
