<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Account;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\UseCase\Account\VerifySecondFactor\VerifySecondFactorRequest;
use App\Application\UseCase\Account\VerifySecondFactor\VerifySecondFactorUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Account\AccountOutput;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Account\SecondFactorCodeInput;
use App\Infrastructure\Security\Symfony\CurrentUser;
use App\Infrastructure\Security\Symfony\SecondFactorGate;
use Symfony\Component\HttpFoundation\RequestStack;

/**
 * Checks the second factor and, when valid, opens the session to the rest of the API.
 *
 * @implements ProcessorInterface<SecondFactorCodeInput, AccountOutput>
 */
final readonly class VerifySecondFactorProcessor implements ProcessorInterface
{
    public function __construct(
        private VerifySecondFactorUseCase $useCase,
        private CurrentUser $currentUser,
        private SecondFactorGate $gate,
        private RequestStack $requests,
    ) {}

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): AccountOutput
    {
        $account = $this->useCase->execute(new VerifySecondFactorRequest($this->currentUser->id(), $data->code))->readModel;
        $request = $this->requests->getCurrentRequest();
        if (null !== $request) {
            $this->gate->clear($request);
        }

        return AccountOutput::fromReadModel($account);
    }
}
