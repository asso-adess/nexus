<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Type;

use App\Domain\ValueObject\Account\PasswordHash;

/**
 * @extends AbstractStringValueType<PasswordHash>
 */
final class PasswordHashType extends AbstractStringValueType
{
    protected function fromString(string $value): PasswordHash
    {
        return new PasswordHash($value);
    }

    protected function valueClass(): string
    {
        return PasswordHash::class;
    }
}
