<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Account;

use App\Domain\Exception\InvalidValueException;

/**
 * The single-use recovery codes of a second factor, kept as SHA-256 fingerprints only: the codes
 * themselves are shown once, at activation. Using one removes it.
 */
final readonly class RecoveryCodes implements \Stringable, \Countable
{
    /**
     * @param list<string> $fingerprints
     */
    private function __construct(
        private array $fingerprints,
    ) {}

    /**
     * @param list<string> $codes
     *
     * @throws InvalidValueException
     */
    public static function fromPlainCodes(array $codes): self
    {
        if ([] === $codes) {
            throw new InvalidValueException('At least one recovery code is required.');
        }

        return new self(array_map(self::fingerprint(...), $codes));
    }

    /**
     * @throws InvalidValueException
     */
    public static function fromString(string $value): self
    {
        $fingerprints = '' === $value ? [] : explode(',', $value);
        foreach ($fingerprints as $fingerprint) {
            if (1 !== preg_match('/^[0-9a-f]{64}$/', $fingerprint)) {
                throw new InvalidValueException('A recovery code fingerprint is a SHA-256 hash.');
            }
        }

        return new self($fingerprints);
    }

    /**
     * The codes left once $code is used, or null when it is not one of them.
     */
    public function without(string $code): ?self
    {
        $fingerprint = self::fingerprint($code);
        if (!\in_array($fingerprint, $this->fingerprints, true)) {
            return null;
        }

        return new self(array_values(array_filter($this->fingerprints, static fn (string $candidate): bool => $candidate !== $fingerprint)));
    }

    public function count(): int
    {
        return \count($this->fingerprints);
    }

    public function __toString(): string
    {
        return implode(',', $this->fingerprints);
    }

    private static function fingerprint(string $code): string
    {
        return hash('sha256', strtoupper(str_replace([' ', '-'], '', trim($code))));
    }
}
