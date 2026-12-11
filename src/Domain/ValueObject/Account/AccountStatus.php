<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Account;

/**
 * Places of the "account" workflow (config/packages/workflow.yaml): a new account
 * waits for a human validation before it can sign in (fake account prevention).
 */
enum AccountStatus: string
{
    case Pending = 'pending';
    case Active = 'active';
    case Rejected = 'rejected';
    case Suspended = 'suspended';
}
