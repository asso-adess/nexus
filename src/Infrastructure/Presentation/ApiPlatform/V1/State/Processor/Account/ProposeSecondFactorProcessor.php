<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Account;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\UseCase\Account\ProposeSecondFactor\ProposeSecondFactorRequest;
use App\Application\UseCase\Account\ProposeSecondFactor\ProposeSecondFactorUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Account\SecondFactorEnrollmentOutput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProcessorInterface<null, SecondFactorEnrollmentOutput>
 */
final readonly class ProposeSecondFactorProcessor implements ProcessorInterface
{
    public function __construct(
        private ProposeSecondFactorUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{id?: string} $uriVariables
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): SecondFactorEnrollmentOutput
    {
        return SecondFactorEnrollmentOutput::fromReadModel($this->useCase->execute(new ProposeSecondFactorRequest($this->currentUser->id()))->readModel);
    }
}
