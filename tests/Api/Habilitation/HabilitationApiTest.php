<?php

declare(strict_types=1);

namespace App\Tests\Api\Habilitation;

use ApiPlatform\Test\ApiTestCase;
use App\Tests\Api\AuthenticationTrait;
use App\Tests\Api\DatabaseResetTrait;

final class HabilitationApiTest extends ApiTestCase
{
    use AuthenticationTrait;
    use DatabaseResetTrait;

    protected static ?bool $alwaysBootKernel = true;

    public function testAnAdministratorOfAStructureManagesItsMembers(): void
    {
        $client = static::createClient();
        $network = self::network();
        self::signedInAs($client, 'chef@adess.test');
        self::habilitations()->grant('chef@adess.test', $network['france'], 'admin');
        self::accounts()->create('lea@adess.test');

        $data = $client->request('POST', "/api/v1/structures/{$network['france']}/habilitations", ['headers' => self::json(), 'json' => ['account' => 'lea@adess.test', 'role' => 'coordinator']])->toArray();
        self::assertResponseStatusCodeSame(201);
        self::assertSame('coordinator', $data['role']);
        self::assertSame('ADESS-FR', $data['structureCode']);

        $members = $client->request('GET', "/api/v1/structures/{$network['france']}/habilitations", ['headers' => self::json()])->toArray();
        self::assertCount(2, $members);

        self::assertIsString($data['id']);
        $client->request('DELETE', '/api/v1/habilitations/'.$data['id']);
        self::assertResponseStatusCodeSame(204);
    }

    public function testDataOfAnotherStructureIsPartitioned(): void
    {
        $client = static::createClient();
        $network = self::network();
        self::signedInAs($client, 'chef@adess.test');
        self::habilitations()->grant('chef@adess.test', $network['france'], 'admin');
        self::accounts()->create('lea@adess.test');

        $client->request('POST', "/api/v1/structures/{$network['belgium']}/habilitations", ['headers' => self::json(), 'json' => ['account' => 'lea@adess.test', 'role' => 'member']]);
        self::assertResponseStatusCodeSame(403);
        $client->request('GET', "/api/v1/structures/{$network['belgium']}/habilitations", ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(403);
    }

    public function testInvalidHabilitationsAreRejected(): void
    {
        $client = static::createClient();
        $network = self::network();
        self::signedInAs($client, 'chef@adess.test');
        $habilitation = self::habilitations()->grant('chef@adess.test', $network['france'], 'admin');
        self::accounts()->create('pending@adess.test', status: 'pending');

        $client->request('POST', "/api/v1/structures/{$network['france']}/habilitations", ['headers' => self::json(), 'json' => ['account' => 'pending@adess.test', 'role' => 'member']]);
        self::assertResponseStatusCodeSame(422);

        $client->request('DELETE', '/api/v1/habilitations/'.$habilitation);
        self::assertResponseStatusCodeSame(422);

        $client->request('POST', "/api/v1/structures/{$network['france']}/habilitations", ['headers' => self::json(), 'json' => ['account' => 'chef@adess.test', 'role' => 'coordinator']]);
        self::assertResponseStatusCodeSame(403, 'Nobody grants or changes their own access.');
        self::signedInAs($client, 'plateforme@adess.test', platformAdmin: true);
        $client->request('POST', "/api/v1/structures/{$network['france']}/habilitations", ['headers' => self::json(), 'json' => ['account' => 'plateforme@adess.test', 'role' => 'admin']]);
        self::assertResponseStatusCodeSame(403, 'Not even a platform administrator.');
    }

    public function testUnknownStructuresAndAccountsAreNotFound(): void
    {
        $client = static::createClient();
        $network = self::network();
        self::signedInAs($client, 'admin@adess.test', platformAdmin: true);

        $client->request('POST', '/api/v1/structures/0193a5a0-0000-7000-8000-000000000000/habilitations', ['headers' => self::json(), 'json' => ['account' => 'x@adess.test', 'role' => 'member']]);
        self::assertResponseStatusCodeSame(404);
        $client->request('POST', "/api/v1/structures/{$network['france']}/habilitations", ['headers' => self::json(), 'json' => ['account' => 'nobody@adess.test', 'role' => 'member']]);
        self::assertResponseStatusCodeSame(404);
    }

    public function testAMemberSeesTheirStructures(): void
    {
        $client = static::createClient();
        $network = self::network();
        self::signedInAs($client, 'lea@adess.test');
        self::habilitations()->grant('lea@adess.test', $network['france'], 'member');

        $mine = $client->request('GET', '/api/v1/me/habilitations', ['headers' => self::json()])->toArray();
        self::assertCount(1, $mine);
        self::assertIsArray($mine[0]);
        self::assertSame('ADESS-FR', $mine[0]['structureCode']);
    }
}
