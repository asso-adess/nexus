<?php

declare(strict_types=1);

namespace App\Application\UseCase\Account\ActivateSecondFactor;

use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Exception\Account\AccountAlreadyExistsException;
use App\Domain\Exception\Account\InvalidSecondFactorException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Repository\AccountRepositoryInterface;
use App\Domain\Port\Security\OneTimePasswordInterface;
use App\Domain\ReadModel\Account\RecoveryCodeList;
use App\Domain\ValueObject\Account\RecoveryCodes;

/**
 * A person confirms the proposed second factor with a code of their authenticator application.
 * It becomes active, and single-use recovery codes are given once (only their fingerprints are kept).
 *
 * @implements UseCaseInterface<ActivateSecondFactorRequest, ActivateSecondFactorResponse>
 */
final readonly class ActivateSecondFactorUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private AccountRepositoryInterface $accounts,
        private OneTimePasswordInterface $oneTimePasswords,
        private ClockInterface $clock,
    ) {}

    /**
     * @param ActivateSecondFactorRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws InvalidSecondFactorException
     * @throws InvalidValueException
     */
    public function execute(UseCaseRequestInterface $request): ActivateSecondFactorResponse
    {
        $account = $this->accessControl->actor($request->actorId);
        $secret = $account->pendingTotpSecret() ?? throw InvalidSecondFactorException::notProposed();
        $step = $this->oneTimePasswords->matchingStep($secret, $request->code, $this->clock->now());
        if (null === $step) {
            throw InvalidSecondFactorException::invalidCode();
        }
        $codes = $this->oneTimePasswords->newRecoveryCodes();
        $account->activateSecondFactor($step, RecoveryCodes::fromPlainCodes($codes));
        try {
            $this->accounts->save($account);
        } catch (AccountAlreadyExistsException) {
            throw new \LogicException('An existing account cannot conflict with itself.');
        }

        return new ActivateSecondFactorResponse(new RecoveryCodeList($codes));
    }
}
