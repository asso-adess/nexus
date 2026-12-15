<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Mandate;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\UseCase\Mandate\RecordMandate\RecordMandateRequest;
use App\Application\UseCase\Mandate\RecordMandate\RecordMandateUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Mandate\RecordMandateInput;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Mandate\MandateOutput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProcessorInterface<RecordMandateInput, MandateOutput>
 */
final readonly class RecordMandateProcessor implements ProcessorInterface
{
    public function __construct(
        private RecordMandateUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{structureId?: string} $uriVariables
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): MandateOutput
    {
        return MandateOutput::fromReadModel($this->useCase->execute(new RecordMandateRequest($this->currentUser->id(), $uriVariables['structureId'] ?? '', $data->account, $data->function, $data->basis, $data->designationReference, $data->startsOn, $data->endsOn, $data->signingPower))->readModel);
    }
}
