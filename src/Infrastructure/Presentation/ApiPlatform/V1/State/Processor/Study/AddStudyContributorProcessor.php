<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Study;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\UseCase\Study\AddStudyContributor\AddStudyContributorRequest;
use App\Application\UseCase\Study\AddStudyContributor\AddStudyContributorUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Study\AddStudyContributorInput;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Study\StudyOutput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProcessorInterface<AddStudyContributorInput, StudyOutput>
 */
final readonly class AddStudyContributorProcessor implements ProcessorInterface
{
    public function __construct(
        private AddStudyContributorUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{id?: string} $uriVariables
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): StudyOutput
    {
        return StudyOutput::fromReadModel($this->useCase->execute(new AddStudyContributorRequest($this->currentUser->id(), $uriVariables['id'] ?? '', $data->email))->readModel);
    }
}
