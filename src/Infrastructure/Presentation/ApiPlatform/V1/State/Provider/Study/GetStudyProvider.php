<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Study;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Application\UseCase\Study\GetStudy\GetStudyRequest;
use App\Application\UseCase\Study\GetStudy\GetStudyUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Study\StudyOutput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProviderInterface<StudyOutput>
 */
final readonly class GetStudyProvider implements ProviderInterface
{
    public function __construct(
        private GetStudyUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{id?: string} $uriVariables
     */
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): StudyOutput
    {
        return StudyOutput::fromReadModel($this->useCase->execute(new GetStudyRequest($this->currentUser->id(), $uriVariables['id'] ?? ''))->readModel);
    }
}
