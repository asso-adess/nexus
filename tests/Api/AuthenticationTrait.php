<?php

declare(strict_types=1);

namespace App\Tests\Api;

use ApiPlatform\Test\Client;
use App\Tests\Support\AccountFactory;

/**
 * Creates accounts and opens a session for API tests.
 */
trait AuthenticationTrait
{
    protected static function accounts(): AccountFactory
    {
        $factory = static::getContainer()->get(AccountFactory::class); // @phpstan-ignore symfonyContainer.serviceNotFound
        \assert($factory instanceof AccountFactory);

        return $factory;
    }

    protected static function signedInAs(Client $client, string $email, string $status = 'active', bool $platformAdmin = false): string
    {
        $id = self::accounts()->create($email, 'Membre '.$email, $status, $platformAdmin);
        $client->loginUser(self::accounts()->securityUser($email));

        return $id;
    }

    /**
     * @return array<string, mixed>
     */
    protected static function json(): array
    {
        return ['Accept' => 'application/json'];
    }
}
