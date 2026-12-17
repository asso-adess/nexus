<?php

declare(strict_types=1);

namespace App\Application\UseCase\Account\ProposeSecondFactor;

use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Exception\Account\AccountAlreadyExistsException;
use App\Domain\Exception\Account\SecondFactorAlreadyActiveException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Port\Repository\AccountRepositoryInterface;
use App\Domain\Port\Security\OneTimePasswordInterface;
use App\Domain\ReadModel\Account\SecondFactorEnrollment;

/**
 * A person starts activating a second factor: a new secret is proposed, to add to an
 * authenticator application. Nothing changes at sign-in until it is confirmed with a valid code.
 *
 * @implements UseCaseInterface<ProposeSecondFactorRequest, ProposeSecondFactorResponse>
 */
final readonly class ProposeSecondFactorUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private AccountRepositoryInterface $accounts,
        private OneTimePasswordInterface $oneTimePasswords,
    ) {}

    /**
     * @param ProposeSecondFactorRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws SecondFactorAlreadyActiveException
     */
    public function execute(UseCaseRequestInterface $request): ProposeSecondFactorResponse
    {
        $account = $this->accessControl->actor($request->actorId);
        if ($account->hasSecondFactor()) {
            throw SecondFactorAlreadyActiveException::create();
        }
        $secret = $this->oneTimePasswords->newSecret();
        $account->proposeSecondFactor($secret);
        try {
            $this->accounts->save($account);
        } catch (AccountAlreadyExistsException) {
            throw new \LogicException('An existing account cannot conflict with itself.');
        }

        return new ProposeSecondFactorResponse(new SecondFactorEnrollment($secret->value(), $this->oneTimePasswords->provisioningUri($secret, $account->email()->value())));
    }
}
