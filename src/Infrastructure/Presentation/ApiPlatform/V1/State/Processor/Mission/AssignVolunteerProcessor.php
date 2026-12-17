<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Mission;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\UseCase\Mission\AssignVolunteer\AssignVolunteerRequest;
use App\Application\UseCase\Mission\AssignVolunteer\AssignVolunteerUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Mission\AssignVolunteerInput;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Mission\ParticipationOutput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProcessorInterface<AssignVolunteerInput, ParticipationOutput>
 */
final readonly class AssignVolunteerProcessor implements ProcessorInterface
{
    public function __construct(
        private AssignVolunteerUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{id?: string} $uriVariables
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): ParticipationOutput
    {
        return ParticipationOutput::fromReadModel($this->useCase->execute(new AssignVolunteerRequest($this->currentUser->id(), $uriVariables['id'] ?? '', $data->accountId))->readModel);
    }
}
