<?php

declare(strict_types=1);

namespace App\Tests\Api\Decision;

use ApiPlatform\Test\ApiTestCase;
use App\Tests\Api\AuthenticationTrait;
use App\Tests\Api\DatabaseResetTrait;

/**
 * LOT 01, traceability: decisions on accounts, memberships and habilitations are kept,
 * and a withdrawn right stays traceable.
 */
final class DecisionHistoryApiTest extends ApiTestCase
{
    use AuthenticationTrait;
    use DatabaseResetTrait;

    protected static ?bool $alwaysBootKernel = true;

    public function testGrantingChangingAndWithdrawingARoleIsKeptInTheHistoryOfTheStructure(): void
    {
        $client = static::createClient();
        $network = self::network();
        self::signedInAs($client, 'chef@adess.test');
        self::habilitations()->grant('chef@adess.test', $network['france'], 'admin');
        $lea = self::accounts()->create('lea@adess.test', 'Léa Bénévole');

        $client->request('POST', "/api/v1/structures/{$network['france']}/habilitations", ['headers' => self::json(), 'json' => ['account' => 'lea@adess.test', 'role' => 'member']]);
        $changed = $client->request('POST', "/api/v1/structures/{$network['france']}/habilitations", ['headers' => self::json(), 'json' => ['account' => 'lea@adess.test', 'role' => 'coordinator']])->toArray();
        $client->request('DELETE', '/api/v1/habilitations/'.(\is_string($changed['id']) ? $changed['id'] : ''));
        self::assertResponseStatusCodeSame(204);

        $history = $client->request('GET', "/api/v1/structures/{$network['france']}/decisions", ['headers' => self::json()])->toArray();
        self::assertResponseStatusCodeSame(200);
        self::assertSame([
            ['habilitation_revoked', 'coordinator', null],
            ['habilitation_changed', 'member', 'coordinator'],
            ['habilitation_granted', null, 'member'],
        ], array_map(static fn (mixed $decision): array => \is_array($decision) ? [$decision['kind'], $decision['previousValue'], $decision['newValue']] : [], $history));
        self::assertIsArray($history[0]);
        self::assertSame([$lea, 'Léa Bénévole', 'ADESS-FR', 'Membre chef@adess.test'], [$history[0]['accountId'], $history[0]['accountName'], $history[0]['structureCode'], $history[0]['decidedByName']]);

        self::assertCount(1, $client->request('GET', "/api/v1/structures/{$network['france']}/habilitations", ['headers' => self::json()])->toArray(), 'The withdrawn role opens no access any more.');
    }

    public function testAMembershipDecisionAndTheRoleItGivesAreKept(): void
    {
        $client = static::createClient();
        $network = self::network();
        self::accounts()->create('chef@adess.test');
        self::habilitations()->grant('chef@adess.test', $network['france'], 'admin');
        self::signedInAs($client, 'lea@adess.test');
        $applied = $client->request('POST', "/api/v1/structures/{$network['france']}/applications", ['headers' => self::json(), 'json' => ['motivation' => 'Je souhaite aider.']])->toArray();

        $client->loginUser(self::accounts()->securityUser('chef@adess.test'));
        $client->request('POST', '/api/v1/applications/'.(\is_string($applied['id']) ? $applied['id'] : '').'/decision', ['headers' => self::json(), 'json' => ['decision' => 'accept']]);

        $history = $client->request('GET', "/api/v1/structures/{$network['france']}/decisions", ['headers' => self::json()])->toArray();
        self::assertEqualsCanonicalizing(['membership_accepted', 'habilitation_granted'], array_map(static fn (mixed $decision): mixed => \is_array($decision) ? $decision['kind'] : null, $history));
    }

    public function testOnlyTheAdministratorsOfTheStructureReadItsHistory(): void
    {
        $client = static::createClient();
        $network = self::network();
        $client->request('GET', "/api/v1/structures/{$network['belgium']}/decisions", ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(401);
        self::signedInAs($client, 'coord@adess.test');
        self::habilitations()->grant('coord@adess.test', $network['france'], 'coordinator');
        self::habilitations()->grant('coord@adess.test', $network['belgium'], 'admin');

        $client->request('GET', "/api/v1/structures/{$network['france']}/decisions", ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(403, 'A coordinator does not read the decisions of the structure.');
        $client->request('GET', "/api/v1/structures/{$network['belgium']}/decisions", ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(200, 'The administrator of another structure reads their own history only.');
        $client->request('GET', '/api/v1/structures/0193a5a0-0000-7000-8000-000000000000/decisions', ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(404);
    }

    public function testAccountDecisionsAreReadByThePersonConcernedAndPlatformAdministrators(): void
    {
        $client = static::createClient();
        self::signedInAs($client, 'admin@adess.test', platformAdmin: true);
        $lea = self::accounts()->create('lea@adess.test', status: 'pending');
        self::accounts()->create('bob@adess.test');

        $client->request('POST', "/api/v1/accounts/{$lea}/review", ['headers' => self::json(), 'json' => ['transition' => 'validate']]);
        $client->request('POST', "/api/v1/accounts/{$lea}/review", ['headers' => self::json(), 'json' => ['transition' => 'suspend']]);
        $client->request('POST', "/api/v1/accounts/{$lea}/review", ['headers' => self::json(), 'json' => ['transition' => 'reinstate']]);

        $history = $client->request('GET', "/api/v1/accounts/{$lea}/decisions", ['headers' => self::json()])->toArray();
        self::assertResponseStatusCodeSame(200);
        self::assertSame([
            ['account_reinstated', 'suspended', 'active', null],
            ['account_suspended', 'active', 'suspended', null],
            ['account_validated', 'pending', 'active', null],
        ], array_map(static fn (mixed $decision): array => \is_array($decision) ? [$decision['kind'], $decision['previousValue'], $decision['newValue'], $decision['structureId']] : [], $history));

        $client->loginUser(self::accounts()->securityUser('lea@adess.test'));
        self::assertCount(3, $client->request('GET', "/api/v1/accounts/{$lea}/decisions", ['headers' => self::json()])->toArray(), 'Everyone reads the decisions about themselves.');

        $client->loginUser(self::accounts()->securityUser('bob@adess.test'));
        $client->request('GET', "/api/v1/accounts/{$lea}/decisions", ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(403);
        $client->request('GET', '/api/v1/accounts/0193a5a0-0000-7000-8000-000000000000/decisions', ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(404);
    }
}
