<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Account;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\UseCase\Account\ResetSecondFactor\ResetSecondFactorRequest;
use App\Application\UseCase\Account\ResetSecondFactor\ResetSecondFactorUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Account\AccountOutput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProcessorInterface<null, AccountOutput>
 */
final readonly class ResetSecondFactorProcessor implements ProcessorInterface
{
    public function __construct(
        private ResetSecondFactorUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{id?: string} $uriVariables
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): AccountOutput
    {
        return AccountOutput::fromReadModel($this->useCase->execute(new ResetSecondFactorRequest($this->currentUser->id(), $uriVariables['id'] ?? ''))->readModel);
    }
}
