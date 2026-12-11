<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Account;

/**
 * What an authenticator application needs to add the account: the secret (to type it) and the
 * otpauth:// address (to read it). Shown only until the second factor is confirmed.
 */
final readonly class SecondFactorEnrollment
{
    public function __construct(
        public string $secret,
        public string $provisioningUri,
    ) {}
}
