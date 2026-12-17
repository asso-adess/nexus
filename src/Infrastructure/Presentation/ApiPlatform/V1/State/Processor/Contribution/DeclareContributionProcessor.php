<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Contribution;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\UseCase\Contribution\DeclareContribution\DeclareContributionRequest;
use App\Application\UseCase\Contribution\DeclareContribution\DeclareContributionUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Contribution\ContributionOutput;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Contribution\DeclareContributionInput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProcessorInterface<DeclareContributionInput, ContributionOutput>
 */
final readonly class DeclareContributionProcessor implements ProcessorInterface
{
    public function __construct(
        private DeclareContributionUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{missionId?: string} $uriVariables
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): ContributionOutput
    {
        return ContributionOutput::fromReadModel($this->useCase->execute(new DeclareContributionRequest($this->currentUser->id(), $uriVariables['missionId'] ?? '', $data->minutes, $data->description))->readModel);
    }
}
