<?php

declare(strict_types=1);

namespace App\Tests\Api\Admin;

use ApiPlatform\Test\ApiTestCase;
use App\Tests\Api\AuthenticationTrait;
use App\Tests\Api\DatabaseResetTrait;

final class DashboardApiTest extends ApiTestCase
{
    use AuthenticationTrait;
    use DatabaseResetTrait;

    protected static ?bool $alwaysBootKernel = true;

    public function testItCountsAccountsAndStructures(): void
    {
        $client = static::createClient();
        self::network();
        self::signedInAs($client, 'admin@adess.test', platformAdmin: true);
        self::accounts()->create('lea@adess.test', status: 'pending');
        self::accounts()->create('marc@adess.test', status: 'pending');

        $data = $client->request('GET', '/api/v1/admin/dashboard', ['headers' => self::json()])->toArray();
        self::assertResponseIsSuccessful();
        self::assertSame(2, $data['pendingAccounts']);
        self::assertSame(1, $data['activeAccounts']);
        self::assertSame(3, $data['structures']);
        self::assertSame(2, $data['nationalAssociations']);
    }

    public function testItIsReservedToPlatformAdministrators(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/v1/admin/dashboard', ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(401);

        self::signedInAs($client, 'lea@adess.test');
        $client->request('GET', '/api/v1/admin/dashboard', ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(403);
    }
}
