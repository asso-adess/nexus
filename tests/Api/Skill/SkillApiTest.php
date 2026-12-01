<?php

declare(strict_types=1);

namespace App\Tests\Api\Skill;

use ApiPlatform\Test\ApiTestCase;
use App\Tests\Api\AuthenticationTrait;
use App\Tests\Api\DatabaseResetTrait;

final class SkillApiTest extends ApiTestCase
{
    use AuthenticationTrait;
    use DatabaseResetTrait;

    protected static ?bool $alwaysBootKernel = true;

    public function testThePlatformMaintainsTheReferential(): void
    {
        $client = static::createClient();
        self::signedInAs($client, 'admin@adess.test', platformAdmin: true);

        $client->request('POST', '/api/v1/skills', ['headers' => self::json(), 'json' => ['code' => 'first-aid', 'labelFr' => 'Premiers secours', 'labelEn' => 'First aid']]);
        self::assertResponseStatusCodeSame(201);
        $client->request('POST', '/api/v1/skills', ['headers' => self::json(), 'json' => ['code' => 'first-aid', 'labelFr' => 'Doublon', 'labelEn' => 'Duplicate']]);
        self::assertResponseStatusCodeSame(409);
        $client->request('POST', '/api/v1/skills', ['headers' => self::json(), 'json' => ['code' => 'Not a slug!', 'labelFr' => 'X', 'labelEn' => 'X']]);
        self::assertResponseStatusCodeSame(422);

        self::assertCount(1, $client->request('GET', '/api/v1/skills', ['headers' => self::json()])->toArray());
    }

    public function testAMemberCannotChangeTheReferential(): void
    {
        $client = static::createClient();
        self::signedInAs($client, 'lea@adess.test');
        $client->request('POST', '/api/v1/skills', ['headers' => self::json(), 'json' => ['code' => 'first-aid', 'labelFr' => 'Premiers secours', 'labelEn' => 'First aid']]);

        self::assertResponseStatusCodeSame(403);
    }

    public function testACoordinatorVerifiesTheSkillOfAMemberOfTheirStructure(): void
    {
        $client = static::createClient();
        $network = self::network();
        $this->skill('first-aid');
        $lea = self::signedInAs($client, 'lea@adess.test');
        self::habilitations()->grant('lea@adess.test', $network['france'], 'member');

        $declared = $client->request('POST', '/api/v1/me/skills', ['headers' => self::json(), 'json' => ['skillCode' => 'first-aid', 'level' => 'expert']])->toArray();
        self::assertResponseStatusCodeSame(201);
        self::assertSame('declared', $declared['status']);
        self::assertIsString($declared['id']);

        $client->request('POST', "/api/v1/member-skills/{$declared['id']}/verify", ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(422);

        self::signedInAs($client, 'bob@adess.test');
        self::habilitations()->grant('bob@adess.test', $network['belgium'], 'coordinator');
        $client->request('POST', "/api/v1/member-skills/{$declared['id']}/verify", ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(403);
        $client->request('GET', "/api/v1/accounts/{$lea}/skills", ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(403);

        self::signedInAs($client, 'chef@adess.test');
        self::habilitations()->grant('chef@adess.test', $network['france'], 'coordinator');
        $verified = $client->request('POST', "/api/v1/member-skills/{$declared['id']}/verify", ['headers' => self::json()])->toArray();
        self::assertResponseStatusCodeSame(200);
        self::assertSame('verified', $verified['status']);
        self::assertCount(1, $client->request('GET', "/api/v1/accounts/{$lea}/skills", ['headers' => self::json()])->toArray());
    }

    public function testUnknownSkillsAreNotFound(): void
    {
        $client = static::createClient();
        self::signedInAs($client, 'lea@adess.test');

        $client->request('POST', '/api/v1/me/skills', ['headers' => self::json(), 'json' => ['skillCode' => 'unknown', 'level' => 'expert']]);
        self::assertResponseStatusCodeSame(404);
        $client->request('POST', '/api/v1/member-skills/0193a5a0-0000-7000-8000-000000000000/verify', ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(404);
    }

    private function skill(string $code): void
    {
        $factory = static::getContainer()->get(\App\Tests\Support\SkillFactory::class); // @phpstan-ignore symfonyContainer.serviceNotFound
        \assert($factory instanceof \App\Tests\Support\SkillFactory);
        $factory->create($code, $code);
    }
}
