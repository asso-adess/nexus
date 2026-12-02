<?php

declare(strict_types=1);

namespace App\Tests\Api\Structure;

use ApiPlatform\Test\ApiTestCase;
use App\Tests\Api\AuthenticationTrait;
use App\Tests\Api\DatabaseResetTrait;

final class StructureApiTest extends ApiTestCase
{
    use AuthenticationTrait;
    use DatabaseResetTrait;

    protected static ?bool $alwaysBootKernel = true;

    public function testItRegistersTheNetwork(): void
    {
        $client = static::createClient();
        self::signedInAs($client, 'admin@adess.test', platformAdmin: true);
        $international = $this->post($client, ['code' => 'ADESS-INT', 'name' => 'ADESS International', 'type' => 'international', 'languages' => ['en', 'fr']]);
        self::assertResponseStatusCodeSame(201);

        $france = $this->post($client, ['code' => 'ADESS-FR', 'name' => 'ADESS France', 'type' => 'national', 'languages' => ['fr'], 'country' => 'FR', 'parentId' => $international['id']]);
        self::assertResponseStatusCodeSame(201);
        self::assertSame($international['id'], $france['parentId']);

        self::assertIsString($france['id']);
        $client->request('GET', '/api/v1/structures/'.$france['id'], ['headers' => ['Accept' => 'application/json']]);
        self::assertResponseIsSuccessful();
        self::assertJsonContains(['code' => 'ADESS-FR', 'country' => 'FR']);

        $list = $client->request('GET', '/api/v1/structures', ['headers' => ['Accept' => 'application/json']])->toArray();
        self::assertCount(2, $list);
    }

    public function testADuplicateCodeIsAConflict(): void
    {
        $client = static::createClient();
        self::signedInAs($client, 'admin@adess.test', platformAdmin: true);
        $this->post($client, ['code' => 'ADESS-INT', 'name' => 'ADESS International', 'type' => 'international', 'languages' => ['en']]);
        $this->post($client, ['code' => 'ADESS-INT', 'name' => 'Duplicate', 'type' => 'international', 'languages' => ['en']]);

        self::assertResponseStatusCodeSame(409);
    }

    public function testInvalidDataIsRejected(): void
    {
        $client = static::createClient();
        self::signedInAs($client, 'admin@adess.test', platformAdmin: true);
        $this->post($client, ['code' => 'ADESS-FR', 'name' => 'ADESS France', 'type' => 'national', 'languages' => ['fr'], 'country' => 'FR']);
        self::assertResponseStatusCodeSame(422);

        $this->post($client, ['code' => '', 'name' => '', 'type' => 'galactic', 'languages' => []]);
        self::assertResponseStatusCodeSame(422);
    }

    public function testAnUnknownStructureIsNotFound(): void
    {
        static::createClient()->request('GET', '/api/v1/structures/0193a5a0-0000-7000-8000-000000000000', ['headers' => ['Accept' => 'application/json']]);
        self::assertResponseStatusCodeSame(404);

        static::createClient()->request('GET', '/api/v1/structures/not-a-uuid', ['headers' => ['Accept' => 'application/json']]);
        self::assertResponseStatusCodeSame(404);
    }

    public function testOnlyAPlatformAdministratorRegistersAStructure(): void
    {
        $client = static::createClient();
        $this->post($client, ['code' => 'ADESS-INT', 'name' => 'ADESS International', 'type' => 'international', 'languages' => ['en']]);
        self::assertResponseStatusCodeSame(401);

        self::signedInAs($client, 'member@adess.test');
        $this->post($client, ['code' => 'ADESS-INT', 'name' => 'ADESS International', 'type' => 'international', 'languages' => ['en']]);
        self::assertResponseStatusCodeSame(403);
    }

    /**
     * @param array<string, mixed> $body
     *
     * @return array<mixed>
     */
    private function post(\ApiPlatform\Test\Client $client, array $body): array
    {
        $response = $client->request('POST', '/api/v1/structures', ['json' => $body, 'headers' => ['Accept' => 'application/json']]);

        return $response->toArray(false);
    }
}
