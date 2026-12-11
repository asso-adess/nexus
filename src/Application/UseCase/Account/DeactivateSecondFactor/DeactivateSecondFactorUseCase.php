<?php

declare(strict_types=1);

namespace App\Application\UseCase\Account\DeactivateSecondFactor;

use App\Application\Service\Security\AccessControl;
use App\Application\Service\Security\SecondFactorCheck;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Exception\Account\AccountAlreadyExistsException;
use App\Domain\Exception\Account\InvalidSecondFactorException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Port\Repository\AccountRepositoryInterface;
use App\Domain\ReadModel\Account\AccountDetails;

/**
 * A person deactivates their second factor, proving it with a valid code.
 *
 * @implements UseCaseInterface<DeactivateSecondFactorRequest, DeactivateSecondFactorResponse>
 */
final readonly class DeactivateSecondFactorUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private AccountRepositoryInterface $accounts,
        private SecondFactorCheck $check,
    ) {}

    /**
     * @param DeactivateSecondFactorRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws InvalidSecondFactorException
     */
    public function execute(UseCaseRequestInterface $request): DeactivateSecondFactorResponse
    {
        $account = $this->accessControl->actor($request->actorId);
        $this->check->verify($account, $request->code);
        $account->removeSecondFactor();
        try {
            $this->accounts->save($account);
        } catch (AccountAlreadyExistsException) {
            throw new \LogicException('An existing account cannot conflict with itself.');
        }

        return new DeactivateSecondFactorResponse(AccountDetails::fromAccount($account));
    }
}
