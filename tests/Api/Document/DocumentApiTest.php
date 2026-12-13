<?php

declare(strict_types=1);

namespace App\Tests\Api\Document;

use ApiPlatform\Test\Client;
use Symfony\Contracts\HttpClient\ResponseInterface;
use ApiPlatform\Test\ApiTestCase;
use App\Tests\Api\AuthenticationTrait;
use App\Tests\Api\DatabaseResetTrait;
use App\Tests\Support\ConcurrentWriter;

/**
 * Document catalogue (issue #114, LOT 01 step 6, DOC-01).
 */
final class DocumentApiTest extends ApiTestCase
{
    use AuthenticationTrait;
    use DatabaseResetTrait;

    protected static ?bool $alwaysBootKernel = true;

    protected function tearDown(): void
    {
        ConcurrentWriter::disarm();
        parent::tearDown();
    }

    public function testADocumentGoesFromPreparationToForceAndAVersionReplacesTheNext(): void
    {
        $client = static::createClient();
        $france = $this->team()['france'];

        $this->as($client, 'chloe@adess.test');
        $document = self::doc($client->request('POST', "/api/v1/structures/{$france}/documents", ['headers' => self::json(), 'json' => ['reference' => 'CH-01', 'title' => 'Charte du bénévole', 'classification' => 'Charte', 'content' => 'Version 1 de la charte (exemple fictif).']]));
        self::assertResponseStatusCodeSame(201);
        self::assertSame('CH-01', $document['reference']);
        self::assertNull($document['inForce']);
        self::assertSame(1, $document['versions'][0]['number']);
        self::assertSame('preparatory', $document['versions'][0]['status']);
        self::assertSame(['version_prepared', 'created'], array_column($document['history'], 'kind'));
        $first = $document['versions'][0]['id'];

        $this->as($client, 'marc@adess.test');
        $client->request('POST', "/api/v1/document-versions/{$first}/status", ['headers' => self::json(), 'json' => ['transition' => 'approve']]);
        self::assertResponseStatusCodeSame(200);
        $inForce = self::doc($client->request('POST', "/api/v1/document-versions/{$first}/status", ['headers' => self::json(), 'json' => ['transition' => 'bring_into_force']]));
        self::assertSame(1, $inForce['inForce']['number'] ?? null);
        self::assertIsString($inForce['inForce']['effectiveFrom'] ?? null);

        $this->as($client, 'chloe@adess.test');
        $prepared = self::doc($client->request('POST', "/api/v1/documents/{$document['id']}/versions", ['headers' => self::json(), 'json' => ['content' => 'Version 2, à relire.']]));
        self::assertResponseStatusCodeSame(201);
        $second = $prepared['versions'][0]['id'];
        self::assertSame(2, $prepared['versions'][0]['number']);
        $revised = self::doc($client->request('POST', "/api/v1/document-versions/{$second}/revision", ['headers' => self::json(), 'json' => ['content' => 'Version 2 relue.']]));
        self::assertResponseStatusCodeSame(200);
        self::assertSame('Version 2 relue.', $revised['versions'][0]['content']);
        self::assertSame(1, $revised['inForce']['number'] ?? null, 'The version in force does not change while the next one is prepared.');

        $this->as($client, 'marc@adess.test');
        $client->request('POST', "/api/v1/document-versions/{$second}/status", ['headers' => self::json(), 'json' => ['transition' => 'approve']]);
        $replaced = self::doc($client->request('POST', "/api/v1/document-versions/{$second}/status", ['headers' => self::json(), 'json' => ['transition' => 'bring_into_force']]));
        self::assertSame(2, $replaced['inForce']['number'] ?? null);
        self::assertSame(['in_force', 'replaced'], array_column($replaced['versions'], 'status'));
        self::assertSame('version_in_force', $replaced['history'][0]['kind']);
        self::assertSame('version_replaced', $replaced['history'][1]['kind']);
        self::assertSame(1, $replaced['history'][1]['versionNumber']);

        $renamed = self::doc($client->request('POST', "/api/v1/documents/{$document['id']}/rename", ['headers' => self::json(), 'json' => ['reference' => 'CH-02', 'title' => 'Charte des bénévoles']]));
        self::assertResponseStatusCodeSame(200);
        self::assertSame('CH-02', $renamed['reference']);
        self::assertNull($renamed['classification']);
        self::assertSame('renamed', $renamed['history'][0]['kind']);
        self::assertSame('CH-01 · Charte du bénévole', $renamed['history'][0]['previousValue']);
        self::assertSame($document['id'], $renamed['id'], 'The identifier stays the same.');

        $this->as($client, 'lea@adess.test');
        $read = self::doc($client->request('GET', "/api/v1/documents/{$document['id']}", ['headers' => self::json()]));
        self::assertResponseStatusCodeSame(200);
        self::assertSame('Version 2 relue.', $read['inForce']['content'] ?? null);
        self::assertCount(1, $read['versions'], 'A member sees the version in force only.');
        self::assertSame([], $read['history']);
        self::assertCount(1, $client->request('GET', "/api/v1/structures/{$france}/documents", ['headers' => self::json()])->toArray());
    }

    public function testOnlyTheMembersOfTheStructureReadItsDocumentsInForce(): void
    {
        $client = static::createClient();
        $network = $this->team();
        $france = $network['france'];
        $document = $this->draft($client, $france);

        $this->as($client, 'lea@adess.test');
        self::assertSame([], $client->request('GET', "/api/v1/structures/{$france}/documents", ['headers' => self::json()])->toArray(), 'A draft is not shown to members.');
        $client->request('GET', "/api/v1/documents/{$document['id']}", ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(404);

        self::signedInAs($client, 'sofie@adess.test');
        self::habilitations()->grant('sofie@adess.test', $network['belgium'], 'admin');
        $client->request('GET', "/api/v1/structures/{$france}/documents", ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(403);
        $client->request('GET', "/api/v1/documents/{$document['id']}", ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(404);

        self::signedInAs($client, 'admin@adess.test', platformAdmin: true);
        $client->request('GET', "/api/v1/structures/{$france}/documents", ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(403, 'Administering the platform opens no document (ADR 0023).');
        $client->request('GET', "/api/v1/documents/{$document['id']}", ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(404);

        $client->getCookieJar()->clear();
        $client->request('GET', "/api/v1/documents/{$document['id']}", ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(401);
    }

    public function testRolesAndTheSeparationBetweenAuthorAndApprover(): void
    {
        $client = static::createClient();
        $france = $this->team()['france'];

        $this->as($client, 'lea@adess.test');
        $client->request('POST', "/api/v1/structures/{$france}/documents", ['headers' => self::json(), 'json' => ['reference' => 'X', 'title' => 'X', 'content' => 'X']]);
        self::assertResponseStatusCodeSame(403, 'A member does not register documents.');

        $document = $this->draft($client, $france);
        $first = $document['versions'][0]['id'];
        $client->request('POST', "/api/v1/document-versions/{$first}/status", ['headers' => self::json(), 'json' => ['transition' => 'approve']]);
        self::assertResponseStatusCodeSame(403, 'A coordinator does not approve.');

        $this->as($client, 'marc@adess.test');
        $own = self::doc($client->request('POST', "/api/v1/documents/{$document['id']}/rename", ['headers' => self::json(), 'json' => ['reference' => 'CH-09', 'title' => 'Charte']]));
        self::assertSame('CH-09', $own['reference']);
        $client->request('POST', "/api/v1/document-versions/{$first}/revision", ['headers' => self::json(), 'json' => ['content' => 'Texte réécrit par l\'administrateur.']]);
        self::assertResponseStatusCodeSame(200);
        $client->request('POST', "/api/v1/document-versions/{$first}/status", ['headers' => self::json(), 'json' => ['transition' => 'approve']]);
        self::assertResponseStatusCodeSame(403, 'Whoever rewrote the text does not approve it either.');
        $mine = self::doc($client->request('POST', "/api/v1/structures/{$france}/documents", ['headers' => self::json(), 'json' => ['reference' => 'RI-01', 'title' => 'Règlement intérieur', 'content' => 'Texte fictif.']]));
        $client->request('POST', "/api/v1/document-versions/{$mine['versions'][0]['id']}/status", ['headers' => self::json(), 'json' => ['transition' => 'approve']]);
        self::assertResponseStatusCodeSame(403, 'Nobody approves a version they wrote.');

        self::accounts()->create('paul@adess.test');
        self::habilitations()->grant('paul@adess.test', $france, 'admin');
        $client->loginUser(self::accounts()->securityUser('paul@adess.test'));
        $approved = self::doc($client->request('POST', "/api/v1/document-versions/{$mine['versions'][0]['id']}/status", ['headers' => self::json(), 'json' => ['transition' => 'approve']]));
        self::assertSame('approved', $approved['versions'][0]['status']);
    }

    public function testInvalidChangesAreRefused(): void
    {
        $client = static::createClient();
        $france = $this->team()['france'];
        $document = $this->draft($client, $france);
        $first = $document['versions'][0]['id'];

        $client->request('POST', "/api/v1/structures/{$france}/documents", ['headers' => self::json(), 'json' => ['reference' => '', 'title' => 'Sans référence', 'content' => 'Texte.']]);
        self::assertResponseStatusCodeSame(422);
        $client->request('POST', "/api/v1/documents/{$document['id']}/versions", ['headers' => self::json(), 'json' => ['content' => 'Une seconde version préparatoire.']]);
        self::assertResponseStatusCodeSame(422, 'One preparatory version at a time.');
        $client->request('POST', "/api/v1/documents/{$document['id']}/rename", ['headers' => self::json(), 'json' => ['reference' => 'CH-01', 'title' => 'Charte du bénévole']]);
        self::assertResponseStatusCodeSame(422, 'Nothing to change.');

        $this->as($client, 'marc@adess.test');
        $client->request('POST', "/api/v1/document-versions/{$first}/status", ['headers' => self::json(), 'json' => ['transition' => 'bring_into_force']]);
        self::assertResponseStatusCodeSame(422, 'A preparatory version is approved first.');
        $client->request('POST', "/api/v1/document-versions/{$first}/status", ['headers' => self::json(), 'json' => ['transition' => 'publish']]);
        self::assertResponseStatusCodeSame(422);
        $client->request('POST', "/api/v1/document-versions/{$first}/status", ['headers' => self::json(), 'json' => ['transition' => 'approve']]);
        self::assertResponseStatusCodeSame(200);
        $client->request('POST', "/api/v1/document-versions/{$first}/revision", ['headers' => self::json(), 'json' => ['content' => 'Modifier une version approuvée.']]);
        self::assertResponseStatusCodeSame(422, 'An approved version is frozen.');
        $archived = self::doc($client->request('POST', "/api/v1/document-versions/{$first}/status", ['headers' => self::json(), 'json' => ['transition' => 'archive']]));
        self::assertSame('archived', $archived['versions'][0]['status']);
        $client->request('POST', "/api/v1/document-versions/{$first}/status", ['headers' => self::json(), 'json' => ['transition' => 'archive']]);
        self::assertResponseStatusCodeSame(422);

        $client->request('GET', '/api/v1/documents/0193a5a0-0000-7000-8000-000000000000', ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(404);
        $client->request('POST', '/api/v1/document-versions/not-an-id/status', ['headers' => self::json(), 'json' => ['transition' => 'approve']]);
        self::assertResponseStatusCodeSame(404);
    }

    public function testTwoVersionsPreparedAtTheSameMomentCannotBothBeSaved(): void
    {
        $client = static::createClient();
        $france = $this->team()['france'];
        $document = $this->draft($client, $france);
        $this->as($client, 'marc@adess.test');
        $client->request('POST', "/api/v1/document-versions/{$document['versions'][0]['id']}/status", ['headers' => self::json(), 'json' => ['transition' => 'approve']]);

        $this->as($client, 'chloe@adess.test');
        ConcurrentWriter::interfereWithNextWrite();
        $client->request('POST', "/api/v1/documents/{$document['id']}/versions", ['headers' => self::json(), 'json' => ['content' => 'Version 2.']]);
        self::assertResponseStatusCodeSame(409);

        $prepared = self::doc($client->request('POST', "/api/v1/documents/{$document['id']}/versions", ['headers' => self::json(), 'json' => ['content' => 'Version 2.']]));
        self::assertResponseStatusCodeSame(201);
        self::assertSame(2, $prepared['versions'][0]['number'], 'The refused attempt took no number.');
    }

    /**
     * @return array{id: string, reference: string, classification: ?string, inForce: ?array{number: int, content: string, effectiveFrom: ?string}, versions: list<array{id: string, number: int, status: string, content: string}>, history: list<array{kind: string, versionNumber: ?int, previousValue: ?string}>}
     */
    private static function doc(ResponseInterface $response): array
    {
        /** @var array{id: string, reference: string, classification: ?string, inForce: ?array{number: int, content: string, effectiveFrom: ?string}, versions: list<array{id: string, number: int, status: string, content: string}>, history: list<array{kind: string, versionNumber: ?int, previousValue: ?string}>} $document */
        $document = $response->toArray();

        return $document;
    }

    /**
     * ADESS France: Marc administers it, Chloé coordinates it, Léa is a member.
     */
    /**
     * @return array<string, string> the network, by key
     */
    private function team(): array
    {
        $network = self::network();
        $france = $network['france'];
        foreach (['marc@adess.test' => 'admin', 'chloe@adess.test' => 'coordinator', 'lea@adess.test' => 'member'] as $email => $role) {
            self::accounts()->create($email);
            self::habilitations()->grant($email, $france, $role);
        }

        return $network;
    }

    private function as(Client $client, string $email): void
    {
        $client->loginUser(self::accounts()->securityUser($email));
    }

    /**
     * A document registered by Chloé, its first version preparatory; Chloé stays signed in.
     *
     * @return array{id: string, reference: string, classification: ?string, inForce: ?array{number: int, content: string, effectiveFrom: ?string}, versions: list<array{id: string, number: int, status: string, content: string}>, history: list<array{kind: string, versionNumber: ?int, previousValue: ?string}>}
     */
    private function draft(Client $client, string $france): array
    {
        $this->as($client, 'chloe@adess.test');
        $document = self::doc($client->request('POST', "/api/v1/structures/{$france}/documents", ['headers' => self::json(), 'json' => ['reference' => 'CH-01', 'title' => 'Charte du bénévole', 'content' => 'Texte fictif de la charte.']]));
        self::assertResponseStatusCodeSame(201);

        return $document;
    }
}
