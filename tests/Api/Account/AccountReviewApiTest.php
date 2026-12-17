<?php

declare(strict_types=1);

namespace App\Tests\Api\Account;

use ApiPlatform\Test\ApiTestCase;
use App\Tests\Api\AuthenticationTrait;
use App\Tests\Api\DatabaseResetTrait;

final class AccountReviewApiTest extends ApiTestCase
{
    use AuthenticationTrait;
    use DatabaseResetTrait;

    protected static ?bool $alwaysBootKernel = true;

    public function testAPlatformAdministratorValidatesThenSuspendsAnAccount(): void
    {
        $client = static::createClient();
        self::signedInAs($client, 'admin@adess.test', platformAdmin: true);
        $lea = self::accounts()->create('lea@adess.test', status: 'pending');

        $pending = $client->request('GET', '/api/v1/accounts?status=pending', ['headers' => self::json()])->toArray();
        self::assertCount(1, $pending);

        $data = $client->request('POST', "/api/v1/accounts/{$lea}/review", ['headers' => self::json(), 'json' => ['transition' => 'validate']])->toArray();
        self::assertResponseStatusCodeSame(200);
        self::assertSame('active', $data['status']);

        $data = $client->request('POST', "/api/v1/accounts/{$lea}/review", ['headers' => self::json(), 'json' => ['transition' => 'suspend']])->toArray();
        self::assertSame('suspended', $data['status']);
    }

    public function testAForbiddenTransitionIsRejected(): void
    {
        $client = static::createClient();
        self::signedInAs($client, 'admin@adess.test', platformAdmin: true);
        $lea = self::accounts()->create('lea@adess.test', status: 'pending');

        $client->request('POST', "/api/v1/accounts/{$lea}/review", ['headers' => self::json(), 'json' => ['transition' => 'suspend']]);
        self::assertResponseStatusCodeSame(422);
    }

    public function testOnlyAPlatformAdministratorReviewsAccounts(): void
    {
        $client = static::createClient();
        $lea = self::accounts()->create('lea@adess.test', status: 'pending');
        $client->request('POST', "/api/v1/accounts/{$lea}/review", ['headers' => self::json(), 'json' => ['transition' => 'validate']]);
        self::assertResponseStatusCodeSame(401);

        self::signedInAs($client, 'member@adess.test');
        $client->request('POST', "/api/v1/accounts/{$lea}/review", ['headers' => self::json(), 'json' => ['transition' => 'validate']]);
        self::assertResponseStatusCodeSame(403);
        $client->request('GET', '/api/v1/accounts', ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(403);
    }

    public function testAnUnknownAccountIsNotFound(): void
    {
        $client = static::createClient();
        self::signedInAs($client, 'admin@adess.test', platformAdmin: true);

        $client->request('POST', '/api/v1/accounts/0193a5a0-0000-7000-8000-000000000000/review', ['headers' => self::json(), 'json' => ['transition' => 'validate']]);
        self::assertResponseStatusCodeSame(404);
    }
}
