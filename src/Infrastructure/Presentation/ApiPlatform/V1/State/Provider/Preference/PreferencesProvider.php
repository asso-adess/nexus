<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Preference;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Application\UseCase\Preference\GetPreferences\GetPreferencesRequest;
use App\Application\UseCase\Preference\GetPreferences\GetPreferencesUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Preference\PreferencesOutput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProviderInterface<PreferencesOutput>
 */
final readonly class PreferencesProvider implements ProviderInterface
{
    public function __construct(
        private GetPreferencesUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    public function provide(Operation $operation, array $uriVariables = [], array $context = []): PreferencesOutput
    {
        return PreferencesOutput::fromReadModel($this->useCase->execute(new GetPreferencesRequest($this->currentUser->id()))->readModel);
    }
}
