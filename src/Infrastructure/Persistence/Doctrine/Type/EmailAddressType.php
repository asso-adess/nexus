<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Type;

use App\Domain\ValueObject\Shared\EmailAddress;

/**
 * @extends AbstractStringValueType<EmailAddress>
 */
final class EmailAddressType extends AbstractStringValueType
{
    protected function fromString(string $value): EmailAddress
    {
        return new EmailAddress($value);
    }

    protected function valueClass(): string
    {
        return EmailAddress::class;
    }
}
