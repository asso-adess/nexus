<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Type;

use App\Domain\ValueObject\Account\AccountId;

/**
 * @extends AbstractIdentifierType<AccountId>
 */
final class AccountIdType extends AbstractIdentifierType
{
    protected function create(string $value): AccountId
    {
        return AccountId::make($value);
    }
}
