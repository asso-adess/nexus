<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Theme;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\UseCase\Theme\CreateTheme\CreateThemeRequest;
use App\Application\UseCase\Theme\CreateTheme\CreateThemeUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Theme\CreateThemeInput;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Theme\ThemeOutput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProcessorInterface<CreateThemeInput, ThemeOutput>
 */
final readonly class CreateThemeProcessor implements ProcessorInterface
{
    public function __construct(
        private CreateThemeUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): ThemeOutput
    {
        return ThemeOutput::fromReadModel($this->useCase->execute(new CreateThemeRequest($this->currentUser->id(), $data->code, $data->labelFr, $data->labelEn, $data->keywords))->readModel);
    }
}
