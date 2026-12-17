<?php

declare(strict_types=1);

namespace App\Domain\Port\Security;

use App\Domain\ValueObject\Account\TotpSecret;

/**
 * Time-based one-time passwords (RFC 6238), compatible with the usual authenticator applications.
 */
interface OneTimePasswordInterface
{
    public function newSecret(): TotpSecret;

    /**
     * The time step matched by $code around $now (the previous, current or next 30-second
     * window), or null when the code is not valid. Steps let the caller refuse a replayed code.
     */
    public function matchingStep(TotpSecret $secret, string $code, \DateTimeImmutable $now): ?int;

    /**
     * The otpauth:// address an authenticator application reads (manually or as a QR code).
     */
    public function provisioningUri(TotpSecret $secret, string $accountName): string;

    /**
     * New single-use recovery codes, shown once to their owner.
     *
     * @return list<string>
     */
    public function newRecoveryCodes(): array;
}
