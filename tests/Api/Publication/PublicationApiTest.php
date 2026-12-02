<?php

declare(strict_types=1);

namespace App\Tests\Api\Publication;

use ApiPlatform\Test\ApiTestCase;
use App\Tests\Api\AuthenticationTrait;
use App\Tests\Api\DatabaseResetTrait;

final class PublicationApiTest extends ApiTestCase
{
    use AuthenticationTrait;
    use DatabaseResetTrait;

    protected static ?bool $alwaysBootKernel = true;

    public function testCoordinatorsWriteAdministratorsPublishAndVisitorsReadInTheirLanguage(): void
    {
        $client = static::createClient();
        $network = self::network();
        $url = "/api/v1/structures/{$network['belgium']}/publications";
        $client->request('POST', $url, ['headers' => self::json(), 'json' => ['language' => 'nl', 'title' => 'Nieuws', 'body' => 'Tekst']]);
        self::assertResponseStatusCodeSame(401);

        self::signedInAs($client, 'coord@adess.test');
        $client->request('POST', $url, ['headers' => self::json(), 'json' => ['language' => 'nl', 'title' => 'Nieuws', 'body' => 'Tekst']]);
        self::assertResponseStatusCodeSame(403);
        self::habilitations()->grant('coord@adess.test', $network['belgium'], 'coordinator');
        $client->request('POST', $url, ['headers' => self::json(), 'json' => ['language' => 'en', 'title' => 'News', 'body' => 'Text']]);
        self::assertResponseStatusCodeSame(422);
        $client->request('POST', $url, ['headers' => self::json(), 'json' => ['language' => 'nl', 'title' => '', 'body' => 'Tekst']]);
        self::assertResponseStatusCodeSame(422);
        $client->request('POST', '/api/v1/structures/00000000-0000-7000-8000-000000000000/publications', ['headers' => self::json(), 'json' => ['language' => 'nl', 'title' => 'Nieuws', 'body' => 'Tekst']]);
        self::assertResponseStatusCodeSame(404);
        $draft = $client->request('POST', $url, ['headers' => self::json(), 'json' => ['language' => 'nl', 'title' => 'Nieuws', 'body' => 'Tekst']])->toArray();
        self::assertResponseStatusCodeSame(201);
        self::assertSame('draft', $draft['status']);
        self::assertIsString($draft['id']);
        self::assertCount(1, $client->request('GET', $url, ['headers' => self::json()])->toArray());

        $client->request('GET', '/api/v1/sites/ADESS-BE/nl', ['headers' => self::json()]);
        self::assertSame([], $client->getResponse()?->toArray()['publications'] ?? null);

        $client->request('POST', "/api/v1/publications/{$draft['id']}/publish", ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(403);
        $client->request('POST', '/api/v1/publications/00000000-0000-7000-8000-000000000000/publish', ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(404);
        $client->request('POST', '/api/v1/publications/unknown/publish', ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(404);

        self::accounts()->create('admin@adess.test', 'Ada Admin');
        self::habilitations()->grant('admin@adess.test', $network['belgium'], 'admin');
        $client->loginUser(self::accounts()->securityUser('admin@adess.test'));
        $published = $client->request('POST', "/api/v1/publications/{$draft['id']}/publish", ['headers' => self::json()])->toArray();
        self::assertResponseStatusCodeSame(200);
        self::assertSame('published', $published['status']);
        $client->request('POST', "/api/v1/publications/{$draft['id']}/publish", ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(422);

        $site = $client->request('GET', '/api/v1/sites/ADESS-BE/nl', ['headers' => self::json()])->toArray();
        self::assertSame(['ADESS Belgique', 'nl', ['fr', 'nl']], [$site['name'], $site['language'], $site['languages']]);
        self::assertIsArray($site['publications']);
        self::assertCount(1, $site['publications']);
        $french = $client->request('GET', '/api/v1/sites/ADESS-BE/fr', ['headers' => self::json()])->toArray();
        self::assertSame([], $french['publications']);
        $client->request('GET', '/api/v1/sites/ADESS-BE/en', ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(404);
        $client->request('GET', '/api/v1/sites/UNKNOWN/fr', ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(404);
    }
}
