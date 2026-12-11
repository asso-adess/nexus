<?php

declare(strict_types=1);

namespace App\Tests\Unit\Infrastructure\Security;

use App\Domain\ValueObject\Account\TotpSecret;
use App\Infrastructure\Security\Totp\Rfc6238OneTimePassword;
use PHPUnit\Framework\TestCase;

final class Rfc6238OneTimePasswordTest extends TestCase
{
    /** The RFC 6238 test secret "12345678901234567890", in base32. */
    private const string RFC_SECRET = 'GEZDGNBVGY3TQOJQGEZDGNBVGY3TQOJQ';

    public function testItMatchesTheReferenceValuesOfRfc6238(): void
    {
        $otp = new Rfc6238OneTimePassword();
        $secret = new TotpSecret(self::RFC_SECRET);

        // RFC 6238, appendix B (SHA-1), last six digits: 94287082 and 07081804.
        self::assertSame(1, $otp->matchingStep($secret, '287082', new \DateTimeImmutable('@59')));
        self::assertSame(37037036, $otp->matchingStep($secret, '081804', new \DateTimeImmutable('@1111111109')));
    }

    public function testAdjacentStepsAreAcceptedForClockDriftButNotFurther(): void
    {
        $otp = new Rfc6238OneTimePassword();
        $secret = new TotpSecret(self::RFC_SECRET);
        $key = Rfc6238OneTimePassword::base32Decode(self::RFC_SECRET);
        $now = new \DateTimeImmutable('@1765400000');
        $step = intdiv(1765400000, 30);

        self::assertSame($step + 1, $otp->matchingStep($secret, Rfc6238OneTimePassword::code($key, $step + 1), $now));
        self::assertSame($step - 1, $otp->matchingStep($secret, Rfc6238OneTimePassword::code($key, $step - 1), $now));
        self::assertNull($otp->matchingStep($secret, Rfc6238OneTimePassword::code($key, $step + 3), $now));
        self::assertNull($otp->matchingStep($secret, 'abcdef', $now));
    }

    public function testSecretsRecoveryCodesAndAddressesAreFitForAuthenticatorApplications(): void
    {
        $otp = new Rfc6238OneTimePassword();
        $secret = $otp->newSecret();

        self::assertSame(32, \strlen($secret->value()));
        self::assertNotSame($secret->value(), $otp->newSecret()->value());
        self::assertCount(8, array_unique($otp->newRecoveryCodes()));
        self::assertMatchesRegularExpression('/^[A-Z2-7]{5}-[A-Z2-7]{5}$/', $otp->newRecoveryCodes()[0]);
        self::assertStringStartsWith('otpauth://totp/ADESS:lea%40adess.test?secret='.$secret->value(), $otp->provisioningUri($secret, 'lea@adess.test'));
    }
}
