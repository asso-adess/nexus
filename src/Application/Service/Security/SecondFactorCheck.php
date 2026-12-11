<?php

declare(strict_types=1);

namespace App\Application\Service\Security;

use App\Domain\Entity\Account;
use App\Domain\Exception\Account\InvalidSecondFactorException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Security\OneTimePasswordInterface;

/**
 * Checks a second-factor code of an account: a one-time password of the authenticator
 * application, used once, or one of the single-use recovery codes.
 */
final readonly class SecondFactorCheck
{
    public function __construct(
        private OneTimePasswordInterface $oneTimePasswords,
        private ClockInterface $clock,
    ) {}

    /**
     * @throws InvalidSecondFactorException
     */
    public function verify(Account $account, string $code): void
    {
        $secret = $account->totpSecret() ?? throw InvalidSecondFactorException::notActive();
        $step = $this->oneTimePasswords->matchingStep($secret, $code, $this->clock->now());
        if (null !== $step) {
            if (!$account->acceptTotpStep($step)) {
                throw InvalidSecondFactorException::invalidCode();
            }

            return;
        }
        if (!$account->useRecoveryCode($code)) {
            throw InvalidSecondFactorException::invalidCode();
        }
    }
}
