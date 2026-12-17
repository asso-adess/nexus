<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Type;

use App\Domain\ValueObject\Account\RecoveryCodes;

/**
 * @extends AbstractStringValueType<RecoveryCodes>
 */
final class RecoveryCodesType extends AbstractStringValueType
{
    protected function fromString(string $value): RecoveryCodes
    {
        return RecoveryCodes::fromString($value);
    }

    protected function valueClass(): string
    {
        return RecoveryCodes::class;
    }
}
