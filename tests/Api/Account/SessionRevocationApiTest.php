<?php

declare(strict_types=1);

namespace App\Tests\Api\Account;

use ApiPlatform\Test\ApiTestCase;
use App\Tests\Api\AuthenticationTrait;
use App\Tests\Api\DatabaseResetTrait;
use App\Tests\Support\AccountFactory;

/**
 * Remote sign-out (issue #94): every session opened before a revocation is refused at its next request.
 */
final class SessionRevocationApiTest extends ApiTestCase
{
    use AuthenticationTrait;
    use DatabaseResetTrait;

    protected static ?bool $alwaysBootKernel = true;

    public function testAPersonClosesTheirOwnSessionsThisOneIncluded(): void
    {
        $client = static::createClient();
        $lea = self::signedInAs($client, 'lea@adess.test');

        $data = $client->request('POST', "/api/v1/accounts/{$lea}/sessions/revoke", ['headers' => self::json()])->toArray();
        self::assertResponseStatusCodeSame(200);
        self::assertSame('lea@adess.test', $data['email']);

        $client->request('GET', '/api/v1/me', ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(401, 'The session opened before the revocation is closed.');

        $client->request('POST', '/api/v1/auth/login', ['json' => ['username' => 'lea@adess.test', 'password' => AccountFactory::PASSWORD]]);
        $client->request('GET', '/api/v1/me', ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(200, 'A new sign-in opens a new session.');

        $history = $client->request('GET', "/api/v1/accounts/{$lea}/decisions", ['headers' => self::json()])->toArray();
        self::assertIsArray($history[0] ?? null);
        self::assertSame('sessions_revoked', $history[0]['kind'] ?? null);
    }

    public function testAPlatformAdministratorClosesTheSessionsOfAnAccount(): void
    {
        $client = static::createClient();
        $lea = self::accounts()->create('lea@adess.test', 'Léa');
        $sessionOfLea = self::accounts()->securityUser('lea@adess.test');
        self::signedInAs($client, 'admin@adess.test', platformAdmin: true);

        $client->request('POST', "/api/v1/accounts/{$lea}/sessions/revoke", ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(200);

        $client->loginUser($sessionOfLea);
        $client->request('GET', '/api/v1/me', ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(401, 'The session Léa opened before the revocation is refused.');
    }

    public function testASuspensionClosesTheSessionsOfTheAccount(): void
    {
        $client = static::createClient();
        $lea = self::accounts()->create('lea@adess.test', 'Léa');
        $sessionOfLea = self::accounts()->securityUser('lea@adess.test');
        self::signedInAs($client, 'admin@adess.test', platformAdmin: true);

        $client->request('POST', "/api/v1/accounts/{$lea}/review", ['headers' => self::json(), 'json' => ['transition' => 'suspend']]);
        self::assertResponseStatusCodeSame(200);
        $client->request('POST', "/api/v1/accounts/{$lea}/review", ['headers' => self::json(), 'json' => ['transition' => 'reinstate']]);
        self::assertResponseStatusCodeSame(200);

        $client->loginUser($sessionOfLea);
        $client->request('GET', '/api/v1/me', ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(401, 'A reinstatement does not reopen the sessions closed by the suspension.');
    }

    public function testOnlyThePersonOrAPlatformAdministratorClosesSessions(): void
    {
        $client = static::createClient();
        $lea = self::accounts()->create('lea@adess.test', 'Léa');

        $client->request('POST', "/api/v1/accounts/{$lea}/sessions/revoke", ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(401);

        self::signedInAs($client, 'marc@adess.test');
        $client->request('POST', "/api/v1/accounts/{$lea}/sessions/revoke", ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(403);

        self::signedInAs($client, 'admin@adess.test', platformAdmin: true);
        $client->request('POST', '/api/v1/accounts/0198a3a0-0000-7000-8000-000000000000/sessions/revoke', ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(404);
    }
}
