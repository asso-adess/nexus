<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Account;

use App\Domain\ValueObject\IdentifierInterface;
use App\Domain\ValueObject\IdentifierTrait;

final readonly class AccountId implements IdentifierInterface
{
    use IdentifierTrait;
}
