<?php

declare(strict_types=1);

namespace App\Domain\Exception\Account;

use App\Domain\Exception\NotFoundException;

final class AccountNotFoundException extends NotFoundException
{
    public static function withId(string $id): self
    {
        return new self(\sprintf('Account "%s" not found.', $id));
    }

    public static function withEmail(): self
    {
        // The address itself is personal data: it never goes in a message.
        return new self('No account matches this email address.');
    }
}
