<?php

declare(strict_types=1);

namespace App\Tests\Api\Publication;

use ApiPlatform\Test\Client;
use ApiPlatform\Test\ApiTestCase;
use App\Tests\Api\AuthenticationTrait;
use App\Tests\Api\DatabaseResetTrait;

final class PublicationSeoApiTest extends ApiTestCase
{
    use AuthenticationTrait;
    use DatabaseResetTrait;

    protected static ?bool $alwaysBootKernel = true;

    public function testAnArticleHasAnAddressUniqueOnItsSiteAndIsReadByIt(): void
    {
        $client = static::createClient();
        $network = self::network();
        self::signedInAs($client, 'admin@adess.test');
        self::habilitations()->grant('admin@adess.test', $network['belgium'], 'admin');
        $url = "/api/v1/structures/{$network['belgium']}/publications";

        $first = $client->request('POST', $url, ['headers' => self::json(), 'json' => ['language' => 'fr', 'title' => 'Collecte d\'hiver à Bruxelles', 'body' => 'Texte', 'metaTitle' => 'Collecte d\'hiver', 'metaDescription' => 'Où déposer vos vêtements']])->toArray();
        self::assertResponseStatusCodeSame(201);
        self::assertIsString($first['id']);
        self::assertSame(['collecte-d-hiver-a-bruxelles', 'Collecte d\'hiver', 'Où déposer vos vêtements'], [$first['slug'], $first['metaTitle'], $first['metaDescription']]);
        $second = $client->request('POST', $url, ['headers' => self::json(), 'json' => ['language' => 'fr', 'title' => 'Collecte d\'hiver à Bruxelles', 'body' => 'Texte']])->toArray();
        self::assertSame('collecte-d-hiver-a-bruxelles-2', $second['slug']);
        $dutch = $client->request('POST', $url, ['headers' => self::json(), 'json' => ['language' => 'nl', 'title' => 'Inzameling', 'body' => 'Tekst', 'slug' => 'collecte-d-hiver-a-bruxelles']])->toArray();
        self::assertResponseStatusCodeSame(201);
        self::assertSame('collecte-d-hiver-a-bruxelles', $dutch['slug']);

        $client->request('POST', $url, ['headers' => self::json(), 'json' => ['language' => 'fr', 'title' => 'Autre', 'body' => 'Texte', 'slug' => 'collecte-d-hiver-a-bruxelles']]);
        self::assertResponseStatusCodeSame(409);
        $client->request('POST', $url, ['headers' => self::json(), 'json' => ['language' => 'fr', 'title' => 'Autre', 'body' => 'Texte', 'slug' => 'Pas une adresse']]);
        self::assertResponseStatusCodeSame(422);
        $client->request('POST', $url, ['headers' => self::json(), 'json' => ['language' => 'fr', 'title' => 'Autre', 'body' => 'Texte', 'metaTitle' => str_repeat('a', 71)]]);
        self::assertResponseStatusCodeSame(422);

        $article = '/api/v1/sites/ADESS-BE/fr/articles/collecte-d-hiver-a-bruxelles';
        $client->request('GET', $article, ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(404);
        $client->request('POST', "/api/v1/publications/{$first['id']}/publish", ['headers' => self::json()]);
        $page = $client->request('GET', $article, ['headers' => self::json()])->toArray();
        self::assertResponseStatusCodeSame(200);
        self::assertIsArray($page['article']);
        self::assertSame(['ADESS Belgique', 'Collecte d\'hiver à Bruxelles'], [$page['name'], $page['article']['title']]);
        $client->request('GET', '/api/v1/sites/ADESS-BE/en/articles/collecte-d-hiver-a-bruxelles', ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(404);

        self::assertSitemapLists($client, ['/fr/site/ADESS-BE/fr', '/fr/site/ADESS-BE/nl', '/fr/site/ADESS-BE/fr/articles/collecte-d-hiver-a-bruxelles'], ['collecte-d-hiver-a-bruxelles-2']);
        $client->request('GET', '/site/UNKNOWN/sitemap.xml');
        self::assertResponseStatusCodeSame(404);
    }

    /**
     * @param list<string> $present
     * @param list<string> $absent
     */
    private static function assertSitemapLists(Client $client, array $present, array $absent): void
    {
        $client->request('GET', '/site/ADESS-BE/sitemap.xml');
        self::assertResponseStatusCodeSame(200);
        self::assertResponseHeaderSame('Content-Type', 'application/xml; charset=UTF-8');
        $xml = (string) $client->getResponse()?->getContent(false);
        foreach ($present as $path) {
            self::assertStringContainsString($path.'</loc>', $xml);
        }
        foreach ($absent as $path) {
            self::assertStringNotContainsString($path, $xml);
        }
    }
}
