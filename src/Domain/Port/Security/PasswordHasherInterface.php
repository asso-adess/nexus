<?php

declare(strict_types=1);

namespace App\Domain\Port\Security;

use App\Domain\Exception\InvalidValueException;
use App\Domain\ValueObject\Account\PasswordHash;
use App\Domain\ValueObject\Account\PlainPassword;

/**
 * Hashes passwords with the algorithm configured by the infrastructure.
 */
interface PasswordHasherInterface
{
    /**
     * @throws InvalidValueException when the hasher produced nothing
     */
    public function hash(PlainPassword $password): PasswordHash;
}
