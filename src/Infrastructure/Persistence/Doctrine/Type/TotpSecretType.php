<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Type;

use App\Domain\ValueObject\Account\TotpSecret;

/**
 * @extends AbstractStringValueType<TotpSecret>
 */
final class TotpSecretType extends AbstractStringValueType
{
    protected function fromString(string $value): TotpSecret
    {
        return new TotpSecret($value);
    }

    protected function valueClass(): string
    {
        return TotpSecret::class;
    }
}
