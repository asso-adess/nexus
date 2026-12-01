<?php

declare(strict_types=1);

namespace App\Tests\Api\Mission;

use ApiPlatform\Test\ApiTestCase;
use App\Tests\Api\AuthenticationTrait;
use App\Tests\Api\DatabaseResetTrait;
use App\Tests\Support\SkillFactory;

final class MissionApiTest extends ApiTestCase
{
    use AuthenticationTrait;
    use DatabaseResetTrait;

    protected static ?bool $alwaysBootKernel = true;

    public function testAMissionIsPublishedAppliedToAndStaffed(): void
    {
        $client = static::createClient();
        $network = self::network();
        $skills = static::getContainer()->get(SkillFactory::class); // @phpstan-ignore symfonyContainer.serviceNotFound
        \assert($skills instanceof SkillFactory);
        $skills->create('first-aid', 'Premiers secours');
        $lea = self::accounts()->create('lea@adess.test', 'Léa');
        self::habilitations()->grant('lea@adess.test', $network['france'], 'member');
        $marc = self::accounts()->create('marc@adess.test', 'Marc');
        self::habilitations()->grant('marc@adess.test', $network['france'], 'member');
        $skills->verified('marc@adess.test', 'first-aid');
        $outsider = self::accounts()->create('bob@adess.test', 'Bob');
        $skills->verified('bob@adess.test', 'first-aid');
        self::signedInAs($client, 'chef@adess.test');
        self::habilitations()->grant('chef@adess.test', $network['france'], 'coordinator');
        $project = $client->request('POST', "/api/v1/structures/{$network['france']}/projects", ['headers' => self::json(), 'json' => ['name' => 'Crues', 'description' => 'Saison des crues']])->toArray();
        self::assertIsString($project['id']);

        $mission = $client->request('POST', "/api/v1/projects/{$project['id']}/missions", ['headers' => self::json(), 'json' => ['title' => 'Tenir le poste de secours', 'description' => 'Samedi', 'dueOn' => '2099-06-01', 'requiredSkill' => 'first-aid']])->toArray();
        self::assertResponseStatusCodeSame(201);
        self::assertIsString($mission['id']);
        $client->request('POST', "/api/v1/projects/{$project['id']}/missions", ['headers' => self::json(), 'json' => ['title' => 'Trop tard', 'description' => 'Hier', 'dueOn' => '2000-01-01']]);
        self::assertResponseStatusCodeSame(422);

        $client->loginUser(self::accounts()->securityUser('lea@adess.test'));
        $client->request('POST', "/api/v1/missions/{$mission['id']}/applications", ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(201);
        $client->request('POST', "/api/v1/missions/{$mission['id']}/applications", ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(409);
        $missions = $client->request('GET', "/api/v1/projects/{$project['id']}/missions", ['headers' => self::json()])->toArray();
        self::assertIsArray($missions[0]);
        self::assertSame('applied', $missions[0]['myParticipation']);
        $client->request('GET', "/api/v1/missions/{$mission['id']}/staffing", ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(403);

        $client->loginUser(self::accounts()->securityUser('chef@adess.test'));
        $staffing = $client->request('GET', "/api/v1/missions/{$mission['id']}/staffing", ['headers' => self::json()])->toArray();
        self::assertSame([['accountId' => $lea, 'name' => 'Léa', 'status' => 'applied']], $staffing['participants']);
        self::assertSame([['accountId' => $marc, 'name' => 'Marc', 'status' => null]], $staffing['suggestions']);

        $client->request('POST', "/api/v1/missions/{$mission['id']}/assignments", ['headers' => self::json(), 'json' => ['accountId' => $marc]]);
        self::assertResponseStatusCodeSame(200);
        $client->request('POST', "/api/v1/missions/{$mission['id']}/assignments", ['headers' => self::json(), 'json' => ['accountId' => $outsider]]);
        self::assertResponseStatusCodeSame(422);
        $client->request('POST', '/api/v1/missions/0193a5a0-0000-7000-8000-000000000000/assignments', ['headers' => self::json(), 'json' => ['accountId' => $marc]]);
        self::assertResponseStatusCodeSame(404);
    }
}
