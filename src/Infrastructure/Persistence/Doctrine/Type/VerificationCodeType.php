<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Type;

use App\Domain\ValueObject\Attestation\VerificationCode;

/**
 * @extends AbstractStringValueType<VerificationCode>
 */
final class VerificationCodeType extends AbstractStringValueType
{
    protected function fromString(string $value): VerificationCode
    {
        return new VerificationCode($value);
    }

    protected function valueClass(): string
    {
        return VerificationCode::class;
    }
}
