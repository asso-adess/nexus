<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Ai;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\UseCase\Ai\SetAiBudget\SetAiBudgetRequest;
use App\Application\UseCase\Ai\SetAiBudget\SetAiBudgetUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Ai\AiUsageOutput;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Ai\SetAiBudgetInput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProcessorInterface<SetAiBudgetInput, AiUsageOutput>
 */
final readonly class SetAiBudgetProcessor implements ProcessorInterface
{
    public function __construct(
        private SetAiBudgetUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{structureId?: string} $uriVariables
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): AiUsageOutput
    {
        return AiUsageOutput::fromReadModel($this->useCase->execute(new SetAiBudgetRequest($this->currentUser->id(), $uriVariables['structureId'] ?? '', $data->monthlyUnits))->readModel);
    }
}
