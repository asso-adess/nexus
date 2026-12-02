<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Theme;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Application\UseCase\Theme\ListThemes\ListThemesRequest;
use App\Application\UseCase\Theme\ListThemes\ListThemesUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Theme\ThemeOutput;

/**
 * @implements ProviderInterface<ThemeOutput>
 */
final readonly class ListThemesProvider implements ProviderInterface
{
    public function __construct(
        private ListThemesUseCase $useCase,
    ) {}

    /**
     * @return list<ThemeOutput>
     */
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): array
    {
        return array_map(ThemeOutput::fromReadModel(...), $this->useCase->execute(new ListThemesRequest())->readModel);
    }
}
