<?php

declare(strict_types=1);

namespace App\Tests\Api\Concurrency;

use ApiPlatform\Test\ApiTestCase;
use App\Domain\Entity\Account;
use App\Domain\Entity\MembershipApplication;
use App\Tests\Api\AuthenticationTrait;
use App\Tests\Api\DatabaseResetTrait;
use App\Tests\Support\ConcurrentWriter;
use Doctrine\DBAL\Connection;

/**
 * Simultaneous operations (issue #111, ADR 0024): a write made on a record that someone else
 * changed in the meantime is refused with a 409, and nothing of the action is saved.
 */
final class ConcurrentModificationApiTest extends ApiTestCase
{
    use AuthenticationTrait;
    use DatabaseResetTrait;

    protected static ?bool $alwaysBootKernel = true;

    protected function tearDown(): void
    {
        ConcurrentWriter::disarm();
        parent::tearDown();
    }

    public function testTwoSimultaneousDecisionsOnTheSameApplicationDoNotOverwriteEachOther(): void
    {
        $client = static::createClient();
        $network = self::network();
        self::accounts()->create('chef@adess.test');
        self::habilitations()->grant('chef@adess.test', $network['france'], 'admin');
        $lea = self::signedInAs($client, 'lea@adess.test');
        $application = $client->request('POST', "/api/v1/structures/{$network['france']}/applications", ['headers' => self::json(), 'json' => ['motivation' => 'Je souhaite aider.']])->toArray();
        self::assertIsString($application['id']);
        $client->loginUser(self::accounts()->securityUser('chef@adess.test'));

        ConcurrentWriter::interfereWithNextWrite();
        $client->request('POST', "/api/v1/applications/{$application['id']}/decision", ['headers' => self::json(), 'json' => ['decision' => 'accept']]);

        self::assertResponseStatusCodeSame(409);
        self::assertSame(MembershipApplication::class, ConcurrentWriter::interferedWith());
        $database = self::getContainer()->get(Connection::class);
        self::assertSame('pending', $database->fetchOne('SELECT status FROM membership_applications WHERE id = ?', [$application['id']]), 'The refused decision is not saved.');
        self::assertSame(0, $database->fetchOne('SELECT COUNT(*) FROM memberships WHERE account_id = ?', [$lea]), 'Nothing of the refused action is saved.');
        self::assertSame(0, $database->fetchOne('SELECT COUNT(*) FROM decision_records WHERE account_id = ?', [$lea]));

        $decided = $client->request('POST', "/api/v1/applications/{$application['id']}/decision", ['headers' => self::json(), 'json' => ['decision' => 'reject']])->toArray();
        self::assertResponseStatusCodeSame(200);
        self::assertSame('rejected', $decided['status']);
        self::assertSame(1, $database->fetchOne('SELECT COUNT(*) FROM decision_records WHERE account_id = ?', [$lea]), 'Only the decision taken on an up-to-date record is kept.');
    }

    public function testASimultaneousReviewOfTheSameAccountIsRefused(): void
    {
        $client = static::createClient();
        self::signedInAs($client, 'admin@adess.test', platformAdmin: true);
        $lea = self::accounts()->create('lea@adess.test', status: 'pending');

        ConcurrentWriter::interfereWithNextWrite();
        $client->request('POST', "/api/v1/accounts/{$lea}/review", ['headers' => self::json(), 'json' => ['transition' => 'validate']]);

        self::assertResponseStatusCodeSame(409);
        self::assertSame(Account::class, ConcurrentWriter::interferedWith());
        self::assertSame('pending', self::getContainer()->get(Connection::class)->fetchOne('SELECT status FROM accounts WHERE id = ?', [$lea]));

        $data = $client->request('POST', "/api/v1/accounts/{$lea}/review", ['headers' => self::json(), 'json' => ['transition' => 'validate']])->toArray();
        self::assertResponseStatusCodeSame(200);
        self::assertSame('active', $data['status']);
    }
}
