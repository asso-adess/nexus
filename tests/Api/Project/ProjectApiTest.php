<?php

declare(strict_types=1);

namespace App\Tests\Api\Project;

use ApiPlatform\Test\ApiTestCase;
use App\Tests\Api\AuthenticationTrait;
use App\Tests\Api\DatabaseResetTrait;
use App\Tests\Support\SkillFactory;

final class ProjectApiTest extends ApiTestCase
{
    use AuthenticationTrait;
    use DatabaseResetTrait;

    protected static ?bool $alwaysBootKernel = true;

    public function testACoordinatorCreatesAProjectSeenByTheMembersOfTheStructureOnly(): void
    {
        $client = static::createClient();
        $network = self::network();
        $skills = static::getContainer()->get(SkillFactory::class); // @phpstan-ignore symfonyContainer.serviceNotFound
        \assert($skills instanceof SkillFactory);
        $skills->create('first-aid', 'Premiers secours');
        self::accounts()->create('lea@adess.test');
        self::habilitations()->grant('lea@adess.test', $network['france'], 'member');
        self::accounts()->create('bob@adess.test');
        self::habilitations()->grant('bob@adess.test', $network['belgium'], 'coordinator');
        self::signedInAs($client, 'chef@adess.test');
        self::habilitations()->grant('chef@adess.test', $network['france'], 'coordinator');

        $project = $client->request('POST', "/api/v1/structures/{$network['france']}/projects", ['headers' => self::json(), 'json' => ['name' => 'Exercice inondation', 'description' => 'Préparer la saison.', 'requiredSkills' => ['first-aid']]])->toArray();
        self::assertResponseStatusCodeSame(201);
        self::assertSame(['first-aid'], $project['requiredSkills']);
        self::assertIsString($project['id']);
        $client->request('POST', "/api/v1/structures/{$network['france']}/projects", ['headers' => self::json(), 'json' => ['name' => 'X', 'description' => 'Y', 'requiredSkills' => ['unknown']]]);
        self::assertResponseStatusCodeSame(404);
        $client->request('POST', "/api/v1/structures/{$network['france']}/projects", ['headers' => self::json(), 'json' => ['name' => '', 'description' => 'Y']]);
        self::assertResponseStatusCodeSame(422);

        $client->loginUser(self::accounts()->securityUser('lea@adess.test'));
        self::assertCount(1, $client->request('GET', "/api/v1/structures/{$network['france']}/projects", ['headers' => self::json()])->toArray());
        $client->request('GET', "/api/v1/projects/{$project['id']}", ['headers' => self::json()]);
        self::assertResponseIsSuccessful();
        $client->request('POST', "/api/v1/structures/{$network['france']}/projects", ['headers' => self::json(), 'json' => ['name' => 'X', 'description' => 'Y']]);
        self::assertResponseStatusCodeSame(403);

        $client->loginUser(self::accounts()->securityUser('bob@adess.test'));
        $client->request('GET', "/api/v1/projects/{$project['id']}", ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(403);
        $client->request('GET', "/api/v1/structures/{$network['france']}/projects", ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(403);
        $client->request('GET', '/api/v1/projects/0193a5a0-0000-7000-8000-000000000000', ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(404);
    }
}
