<?php

declare(strict_types=1);

namespace App\Tests\Api\Account;

use ApiPlatform\Test\ApiTestCase;
use App\Tests\Api\AuthenticationTrait;
use App\Tests\Api\DatabaseResetTrait;
use App\Tests\Support\AccountFactory;

final class AccountApiTest extends ApiTestCase
{
    use AuthenticationTrait;
    use DatabaseResetTrait;

    protected static ?bool $alwaysBootKernel = true;

    public function testAVisitorRegistersAPendingAccount(): void
    {
        $data = static::createClient()->request('POST', '/api/v1/accounts', ['headers' => self::json(), 'json' => [
            'email' => 'Lea@Example.org', 'displayName' => 'Léa', 'password' => AccountFactory::PASSWORD,
        ]])->toArray();

        self::assertResponseStatusCodeSame(201);
        self::assertSame('lea@example.org', $data['email']);
        self::assertSame('pending', $data['status']);
        self::assertFalse($data['platformAdmin']);
        self::assertArrayNotHasKey('password', $data);
    }

    public function testAnEmailAddressIsUsedOnce(): void
    {
        $client = static::createClient();
        self::accounts()->create('lea@example.org');
        $client->request('POST', '/api/v1/accounts', ['headers' => self::json(), 'json' => [
            'email' => 'LEA@example.org', 'displayName' => 'Léa', 'password' => AccountFactory::PASSWORD,
        ]]);

        self::assertResponseStatusCodeSame(409);
    }

    public function testAWeakPasswordIsRejected(): void
    {
        static::createClient()->request('POST', '/api/v1/accounts', ['headers' => self::json(), 'json' => [
            'email' => 'lea@example.org', 'displayName' => 'Léa', 'password' => 'short',
        ]]);

        self::assertResponseStatusCodeSame(422);
    }

    public function testOnlyAnActiveAccountSignsIn(): void
    {
        $client = static::createClient();
        self::accounts()->create('active@example.org');
        self::accounts()->create('pending@example.org', status: 'pending');

        $client->request('POST', '/api/v1/auth/login', ['json' => ['username' => 'pending@example.org', 'password' => AccountFactory::PASSWORD]]);
        self::assertResponseStatusCodeSame(401);

        $client->request('POST', '/api/v1/auth/login', ['json' => ['username' => 'active@example.org', 'password' => 'wrong-password-123']]);
        self::assertResponseStatusCodeSame(401);

        $client->request('POST', '/api/v1/auth/login', ['json' => ['username' => 'active@example.org', 'password' => AccountFactory::PASSWORD]]);
        self::assertResponseIsSuccessful();

        $me = $client->request('GET', '/api/v1/me', ['headers' => self::json()])->toArray();
        self::assertSame('active@example.org', $me['email']);
        self::assertSame('active', $me['status']);
    }

    public function testMeRequiresASession(): void
    {
        static::createClient()->request('GET', '/api/v1/me', ['headers' => self::json()]);

        self::assertResponseStatusCodeSame(401);
    }
}
