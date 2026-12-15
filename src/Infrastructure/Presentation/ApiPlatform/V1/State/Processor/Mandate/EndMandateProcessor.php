<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Mandate;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\UseCase\Mandate\EndMandate\EndMandateRequest;
use App\Application\UseCase\Mandate\EndMandate\EndMandateUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Mandate\EndMandateInput;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Mandate\MandateOutput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProcessorInterface<EndMandateInput, MandateOutput>
 */
final readonly class EndMandateProcessor implements ProcessorInterface
{
    public function __construct(
        private EndMandateUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{id?: string} $uriVariables
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): MandateOutput
    {
        return MandateOutput::fromReadModel($this->useCase->execute(new EndMandateRequest($this->currentUser->id(), $uriVariables['id'] ?? '', $data->reference))->readModel);
    }
}
