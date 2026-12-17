<?php

declare(strict_types=1);

namespace App\Tests\Api\Publication;

use ApiPlatform\Test\ApiTestCase;
use ApiPlatform\Test\Client;
use App\Tests\Api\AuthenticationTrait;
use App\Tests\Api\DatabaseResetTrait;

final class PublicationSearchApiTest extends ApiTestCase
{
    use AuthenticationTrait;
    use DatabaseResetTrait;

    protected static ?bool $alwaysBootKernel = true;

    public function testReadersSearchAndPageThroughTheArticles(): void
    {
        $client = static::createClient();
        $network = self::network();
        self::signedInAs($client, 'admin@adess.test');
        self::habilitations()->grant('admin@adess.test', $network['belgium'], 'admin');
        for ($number = 1; $number <= 11; ++$number) {
            self::published($client, $network['belgium'], ['title' => 'Collecte n°'.$number, 'body' => 'Vêtements chauds.']);
        }
        self::published($client, $network['belgium'], ['title' => 'Vague de froid', 'excerpt' => 'Les bons réflexes', 'blocks' => [['type' => 'quote', 'text' => 'Être solidaire', 'author' => 'Marc']]]);
        $client->request('POST', "/api/v1/structures/{$network['belgium']}/publications", ['headers' => self::json(), 'json' => ['language' => 'fr', 'title' => 'Brouillon réflexes', 'body' => 'Pas encore en ligne.']]);
        $client->getCookieJar()->clear();

        $first = self::site($client, '');
        self::assertSame([1, 2, 12, null], [$first['page'], $first['pages'], $first['total'], $first['query']]);
        self::assertIsArray($first['publications']);
        self::assertCount(10, $first['publications']);
        $second = self::site($client, '?page=2');
        self::assertIsArray($second['publications']);
        self::assertSame(['Collecte n°2', 'Collecte n°1'], array_column($second['publications'], 'title'));
        $beyond = self::site($client, '?page=3');
        self::assertSame([], $beyond['publications']);

        $search = self::site($client, '?q='.rawurlencode('REFLEXES'));
        self::assertSame([1, 'REFLEXES'], [$search['total'], $search['query']], 'Accents and case are ignored, drafts are not searched.');
        self::assertSame(1, self::site($client, '?q='.rawurlencode('être solidaire'))['total'], 'The content of the blocks is searched.');
        self::assertSame(11, self::site($client, '?q=collecte+chauds')['total'], 'Every word must match.');
        self::assertSame(0, self::site($client, '?q=collecte+froid')['total']);
        self::assertSame(0, self::site($client, '?q=collecte&tag=inconnu')['total'], 'Search narrows the other filters.');

        $client->request('GET', '/api/v1/sites/ADESS-BE/fr?q=a', ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(422);
        $client->request('GET', '/api/v1/sites/ADESS-BE/fr?page=0', ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(422);
    }

    public function testEachSiteHasAnRssFeed(): void
    {
        $client = static::createClient();
        $network = self::network();
        self::signedInAs($client, 'admin@adess.test');
        self::habilitations()->grant('admin@adess.test', $network['belgium'], 'admin');
        self::published($client, $network['belgium'], ['title' => 'Collecte & partage', 'body' => 'Déposez vos dons.', 'tags' => ['dons']]);
        self::published($client, $network['belgium'], ['language' => 'nl', 'title' => 'Inzameling', 'body' => 'Breng uw giften.']);
        $client->getCookieJar()->clear();

        $client->getKernelBrowser()->request('GET', '/site/ADESS-BE/fr/rss.xml');
        $response = $client->getKernelBrowser()->getResponse();
        self::assertSame(200, $response->getStatusCode());
        self::assertStringStartsWith('application/rss+xml', (string) $response->headers->get('Content-Type'));
        $feed = simplexml_load_string((string) $response->getContent());
        self::assertNotFalse($feed);
        self::assertSame('fr', (string) $feed->channel->language);
        self::assertCount(1, $feed->channel->item, 'Only the articles of the site in this language.');
        $item = $feed->channel->item[0];
        self::assertNotNull($item);
        self::assertSame(['Collecte & partage', 'Déposez vos dons.', 'dons'], [(string) $item->title, (string) $item->description, (string) $item->category]);
        self::assertStringEndsWith('/fr/site/ADESS-BE/fr/articles/collecte-partage', (string) $item->link);
        self::assertNotFalse(\DateTimeImmutable::createFromFormat(\DATE_RSS, (string) $item->pubDate));

        $client->getKernelBrowser()->request('GET', '/site/ADESS-BE/it/rss.xml');
        self::assertSame(404, $client->getKernelBrowser()->getResponse()->getStatusCode());
        $client->getKernelBrowser()->request('GET', '/site/NOWHERE/fr/rss.xml');
        self::assertSame(404, $client->getKernelBrowser()->getResponse()->getStatusCode());
    }

    /**
     * @param array<string, mixed> $publication
     */
    private static function published(Client $client, string $structure, array $publication): void
    {
        $written = $client->request('POST', "/api/v1/structures/{$structure}/publications", ['headers' => self::json(), 'json' => $publication + ['language' => 'fr']])->toArray();
        self::assertIsString($written['id']);
        $client->request('POST', "/api/v1/publications/{$written['id']}/transitions", ['headers' => self::json(), 'json' => ['transition' => 'publish']]);
        self::assertResponseStatusCodeSame(200);
    }

    /**
     * @return array<mixed>
     */
    private static function site(Client $client, string $query): array
    {
        $site = $client->request('GET', '/api/v1/sites/ADESS-BE/fr'.$query, ['headers' => self::json()])->toArray();
        self::assertResponseStatusCodeSame(200);

        return $site;
    }
}
