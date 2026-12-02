<?php

declare(strict_types=1);

namespace App\Infrastructure\Identity\Php;

use App\Domain\Exception\InvalidValueException;
use App\Domain\Port\Identity\VerificationCodeGeneratorInterface;
use App\Domain\ValueObject\Attestation\VerificationCode;
use Random\Randomizer;

/**
 * Verification codes drawn with PHP's CSPRNG (\Random\Randomizer on the secure engine).
 */
final readonly class RandomVerificationCodeGenerator implements VerificationCodeGeneratorInterface
{
    public function generate(): VerificationCode
    {
        $characters = new Randomizer()->getBytesFromString(VerificationCode::ALPHABET, 12);
        try {
            return new VerificationCode(implode('-', str_split($characters, 4)));
        } catch (InvalidValueException $exception) {
            throw new \LogicException('Codes drawn from the alphabet are always valid.', previous: $exception);
        }
    }
}
