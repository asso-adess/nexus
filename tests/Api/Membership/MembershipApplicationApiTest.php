<?php

declare(strict_types=1);

namespace App\Tests\Api\Membership;

use ApiPlatform\Test\ApiTestCase;
use App\Tests\Api\AuthenticationTrait;
use App\Tests\Api\DatabaseResetTrait;

final class MembershipApplicationApiTest extends ApiTestCase
{
    use AuthenticationTrait;
    use DatabaseResetTrait;

    protected static ?bool $alwaysBootKernel = true;

    public function testAnAdministratorAcceptsAnApplicationAndTheApplicantBecomesMember(): void
    {
        $client = static::createClient();
        $network = self::network();
        self::accounts()->create('chef@adess.test');
        self::habilitations()->grant('chef@adess.test', $network['france'], 'admin');
        self::signedInAs($client, 'lea@adess.test');

        $applied = $client->request('POST', "/api/v1/structures/{$network['france']}/applications", ['headers' => self::json(), 'json' => ['motivation' => 'Je souhaite aider.']])->toArray();
        self::assertResponseStatusCodeSame(201);
        self::assertSame('pending', $applied['status']);
        self::assertIsString($applied['id']);
        $client->request('POST', "/api/v1/structures/{$network['france']}/applications", ['headers' => self::json(), 'json' => ['motivation' => 'Encore.']]);
        self::assertResponseStatusCodeSame(409);
        $client->request('GET', "/api/v1/structures/{$network['france']}/applications", ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(403);
        $client->request('POST', "/api/v1/applications/{$applied['id']}/decision", ['headers' => self::json(), 'json' => ['decision' => 'accept']]);
        self::assertResponseStatusCodeSame(403);

        $client->loginUser(self::accounts()->securityUser('chef@adess.test'));
        self::assertCount(1, $client->request('GET', "/api/v1/structures/{$network['france']}/applications?status=pending", ['headers' => self::json()])->toArray());
        $decided = $client->request('POST', "/api/v1/applications/{$applied['id']}/decision", ['headers' => self::json(), 'json' => ['decision' => 'accept']])->toArray();
        self::assertResponseStatusCodeSame(200);
        self::assertSame('accepted', $decided['status']);
        $client->request('POST', "/api/v1/applications/{$applied['id']}/decision", ['headers' => self::json(), 'json' => ['decision' => 'reject']]);
        self::assertResponseStatusCodeSame(422);

        $client->loginUser(self::accounts()->securityUser('lea@adess.test'));
        $client->request('POST', "/api/v1/structures/{$network['france']}/applications", ['headers' => self::json(), 'json' => ['motivation' => 'Encore.']]);
        self::assertResponseStatusCodeSame(409);
    }

    public function testInvalidRequests(): void
    {
        $client = static::createClient();
        $network = self::network();
        $client->request('POST', "/api/v1/structures/{$network['france']}/applications", ['headers' => self::json(), 'json' => ['motivation' => 'x']]);
        self::assertResponseStatusCodeSame(401);

        self::signedInAs($client, 'lea@adess.test');
        $client->request('POST', "/api/v1/structures/{$network['france']}/applications", ['headers' => self::json(), 'json' => ['motivation' => '']]);
        self::assertResponseStatusCodeSame(422);
        $client->request('POST', '/api/v1/structures/0193a5a0-0000-7000-8000-000000000000/applications', ['headers' => self::json(), 'json' => ['motivation' => 'x']]);
        self::assertResponseStatusCodeSame(404);
        $client->request('POST', '/api/v1/applications/0193a5a0-0000-7000-8000-000000000000/decision', ['headers' => self::json(), 'json' => ['decision' => 'accept']]);
        self::assertResponseStatusCodeSame(404);
    }
}
