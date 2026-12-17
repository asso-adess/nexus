<?php

declare(strict_types=1);

namespace App\Infrastructure\Security\Totp;

use App\Domain\Exception\InvalidValueException;
use App\Domain\Port\Security\OneTimePasswordInterface;
use App\Domain\ValueObject\Account\TotpSecret;

/**
 * Time-based one-time passwords (RFC 6238, HMAC-SHA1, 6 digits, 30-second steps), as read by the
 * usual authenticator applications. A code of the previous or next step is accepted, for clock drift.
 */
final readonly class Rfc6238OneTimePassword implements OneTimePasswordInterface
{
    private const string ALPHABET = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
    private const int PERIOD = 30;
    private const int DIGITS = 6;
    private const string ISSUER = 'ADESS';

    public function newSecret(): TotpSecret
    {
        try {
            return new TotpSecret(self::base32Encode(random_bytes(20)));
        } catch (InvalidValueException) {
            throw new \LogicException('20 random bytes always make a valid 32-character secret.');
        }
    }

    public function matchingStep(TotpSecret $secret, string $code, \DateTimeImmutable $now): ?int
    {
        $code = preg_replace('/\s+/', '', $code) ?? '';
        if (1 !== preg_match('/^\d{6}$/', $code)) {
            return null;
        }
        $key = self::base32Decode($secret->value());
        $current = intdiv($now->getTimestamp(), self::PERIOD);
        foreach ([$current - 1, $current, $current + 1] as $step) {
            if (hash_equals(self::code($key, $step), $code)) {
                return $step;
            }
        }

        return null;
    }

    public function provisioningUri(TotpSecret $secret, string $accountName): string
    {
        return \sprintf(
            'otpauth://totp/%s:%s?secret=%s&issuer=%s&algorithm=SHA1&digits=%d&period=%d',
            rawurlencode(self::ISSUER),
            rawurlencode($accountName),
            $secret->value(),
            rawurlencode(self::ISSUER),
            self::DIGITS,
            self::PERIOD,
        );
    }

    public function newRecoveryCodes(): array
    {
        $codes = [];
        for ($i = 0; $i < 8; ++$i) {
            $raw = self::base32Encode(random_bytes(10));
            $codes[] = substr($raw, 0, 5).'-'.substr($raw, 5, 5);
        }

        return $codes;
    }

    /**
     * The code of a time step (RFC 4226 dynamic truncation).
     */
    public static function code(string $key, int $step): string
    {
        $hash = hash_hmac('sha1', pack('J', $step), $key, true);
        $offset = \ord($hash[19]) & 0x0F;
        $binary = ((\ord($hash[$offset]) & 0x7F) << 24)
            | ((\ord($hash[$offset + 1]) & 0xFF) << 16)
            | ((\ord($hash[$offset + 2]) & 0xFF) << 8)
            | (\ord($hash[$offset + 3]) & 0xFF);

        return str_pad((string) ($binary % 10 ** self::DIGITS), self::DIGITS, '0', \STR_PAD_LEFT);
    }

    public static function base32Decode(string $value): string
    {
        $bits = '';
        foreach (str_split($value) as $character) {
            $bits .= str_pad(decbin((int) strpos(self::ALPHABET, $character)), 5, '0', \STR_PAD_LEFT);
        }
        $bytes = '';
        foreach (str_split($bits, 8) as $byte) {
            if (8 === \strlen($byte)) {
                $bytes .= \chr(((int) bindec($byte)) & 0xFF);
            }
        }

        return $bytes;
    }

    private static function base32Encode(string $bytes): string
    {
        $bits = '';
        foreach (str_split($bytes) as $byte) {
            $bits .= str_pad(decbin(\ord($byte)), 8, '0', \STR_PAD_LEFT);
        }
        $encoded = '';
        foreach (str_split($bits, 5) as $chunk) {
            $encoded .= self::ALPHABET[(int) bindec(str_pad($chunk, 5, '0'))];
        }

        return $encoded;
    }
}
