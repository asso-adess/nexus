<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Ai;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\UseCase\Ai\SwitchAi\SwitchAiRequest;
use App\Application\UseCase\Ai\SwitchAi\SwitchAiUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Ai\AiUsageOutput;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Ai\SwitchAiInput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProcessorInterface<SwitchAiInput, AiUsageOutput>
 */
final readonly class SwitchAiProcessor implements ProcessorInterface
{
    public function __construct(
        private SwitchAiUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{structureId?: string} $uriVariables
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): AiUsageOutput
    {
        return AiUsageOutput::fromReadModel($this->useCase->execute(new SwitchAiRequest($this->currentUser->id(), $uriVariables['structureId'] ?? '', true === $data->enabled))->readModel);
    }
}
