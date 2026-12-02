<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Contribution;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\UseCase\Contribution\ReviewContribution\ReviewContributionRequest;
use App\Application\UseCase\Contribution\ReviewContribution\ReviewContributionUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Contribution\ContributionOutput;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Contribution\ReviewContributionInput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProcessorInterface<ReviewContributionInput, ContributionOutput>
 */
final readonly class ReviewContributionProcessor implements ProcessorInterface
{
    public function __construct(
        private ReviewContributionUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{id?: string} $uriVariables
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): ContributionOutput
    {
        return ContributionOutput::fromReadModel($this->useCase->execute(new ReviewContributionRequest($this->currentUser->id(), $uriVariables['id'] ?? '', $data->decision))->readModel);
    }
}
