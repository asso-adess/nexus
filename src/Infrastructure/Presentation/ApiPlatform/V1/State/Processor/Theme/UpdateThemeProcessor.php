<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Theme;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\UseCase\Theme\UpdateTheme\UpdateThemeRequest;
use App\Application\UseCase\Theme\UpdateTheme\UpdateThemeUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Theme\ThemeOutput;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Theme\UpdateThemeInput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProcessorInterface<UpdateThemeInput, ThemeOutput>
 */
final readonly class UpdateThemeProcessor implements ProcessorInterface
{
    public function __construct(
        private UpdateThemeUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{code?: string} $uriVariables
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): ThemeOutput
    {
        return ThemeOutput::fromReadModel($this->useCase->execute(new UpdateThemeRequest($this->currentUser->id(), $uriVariables['code'] ?? '', $data->labelFr, $data->labelEn, $data->keywords))->readModel);
    }
}
