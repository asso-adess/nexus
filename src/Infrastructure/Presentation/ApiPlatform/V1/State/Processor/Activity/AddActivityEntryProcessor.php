<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Activity;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\UseCase\Activity\AddActivityEntry\AddActivityEntryRequest;
use App\Application\UseCase\Activity\AddActivityEntry\AddActivityEntryUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Activity\ActivityLogEntryOutput;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Activity\AddActivityEntryInput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProcessorInterface<AddActivityEntryInput, ActivityLogEntryOutput>
 */
final readonly class AddActivityEntryProcessor implements ProcessorInterface
{
    public function __construct(
        private AddActivityEntryUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): ActivityLogEntryOutput
    {
        return ActivityLogEntryOutput::fromReadModel($this->useCase->execute(new AddActivityEntryRequest($this->currentUser->id(), $data->day, $data->title, $data->minutes))->readModel);
    }
}
