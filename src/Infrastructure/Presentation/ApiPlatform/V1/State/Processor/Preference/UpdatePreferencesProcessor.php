<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Preference;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\UseCase\Preference\UpdatePreferences\UpdatePreferencesRequest;
use App\Application\UseCase\Preference\UpdatePreferences\UpdatePreferencesUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Preference\PreferencesInput;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Preference\PreferencesOutput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProcessorInterface<PreferencesInput, PreferencesOutput>
 */
final readonly class UpdatePreferencesProcessor implements ProcessorInterface
{
    public function __construct(
        private UpdatePreferencesUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): PreferencesOutput
    {
        return PreferencesOutput::fromReadModel($this->useCase->execute(new UpdatePreferencesRequest($this->currentUser->id(), $data->digestFrequency, $data->quietFrom, $data->quietUntil, $data->availability))->readModel);
    }
}
