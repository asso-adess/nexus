<?php

declare(strict_types=1);

namespace App\Tests\Api\Publication;

use ApiPlatform\Test\ApiTestCase;
use ApiPlatform\Test\Client;
use App\Tests\Api\AuthenticationTrait;
use App\Tests\Api\DatabaseResetTrait;

final class PublicationTranslationApiTest extends ApiTestCase
{
    use AuthenticationTrait;
    use DatabaseResetTrait;

    protected static ?bool $alwaysBootKernel = true;

    public function testAnArticleIsTranslatedInTheOtherLanguagesOfItsSite(): void
    {
        $client = static::createClient();
        $network = self::network();
        self::signedInAs($client, 'admin@adess.test');
        self::habilitations()->grant('admin@adess.test', $network['belgium'], 'admin');
        $source = $client->request('POST', "/api/v1/structures/{$network['belgium']}/publications", ['headers' => self::json(), 'json' => ['language' => 'fr', 'title' => 'Vague de froid', 'body' => 'Couvrez-vous.', 'tags' => ['hiver'], 'excerpt' => 'Les réflexes.']])->toArray();
        self::assertIsString($source['id']);
        $id = $source['id'];

        $translation = self::translate($client, $id, ['language' => 'nl', 'title' => 'Koudegolf']);
        self::assertResponseStatusCodeSame(201);
        self::assertSame(['nl', 'Koudegolf', 'koudegolf', 'draft', 'Couvrez-vous.', ['hiver'], 'Les réflexes.'], [$translation['language'], $translation['title'], $translation['slug'], $translation['status'], $translation['body'], $translation['tags'], $translation['excerpt']], 'A translation starts from the content of its source.');

        self::translate($client, $id, ['language' => 'nl', 'title' => 'Opnieuw']);
        self::assertResponseStatusCodeSame(409);
        self::translate($client, $id, ['language' => 'fr', 'title' => 'Encore']);
        self::assertResponseStatusCodeSame(422);
        self::translate($client, $id, ['language' => 'it', 'title' => 'Ondata di freddo']);
        self::assertResponseStatusCodeSame(422);
        self::translate($client, $id, ['language' => 'nl', 'title' => '']);
        self::assertResponseStatusCodeSame(422);
        self::translate($client, '00000000-0000-7000-8000-000000000000', ['language' => 'nl', 'title' => 'Koudegolf']);
        self::assertResponseStatusCodeSame(404);

        $editor = $client->request('GET', "/api/v1/publications/{$id}", ['headers' => self::json()])->toArray();
        self::assertIsArray($editor['translations']);
        self::assertSame(['nl'], array_column($editor['translations'], 'language'));
        self::assertSame([], $editor['missingLanguages']);
        self::assertIsString($translation['id']);
        $fromTranslation = $client->request('GET', "/api/v1/publications/{$translation['id']}", ['headers' => self::json()])->toArray();
        self::assertIsArray($fromTranslation['translations']);
        self::assertSame(['fr'], array_column($fromTranslation['translations'], 'language'));

        $client->request('POST', "/api/v1/publications/{$id}/transitions", ['headers' => self::json(), 'json' => ['transition' => 'publish']]);
        self::assertSame([], self::onlineTranslations($client, 'fr', 'vague-de-froid'), 'A draft translation is not offered to readers.');
        $client->request('POST', "/api/v1/publications/{$translation['id']}/transitions", ['headers' => self::json(), 'json' => ['transition' => 'publish']]);
        self::assertSame([['language' => 'nl', 'slug' => 'koudegolf']], self::onlineTranslations($client, 'fr', 'vague-de-froid'));
        self::assertSame([['language' => 'fr', 'slug' => 'vague-de-froid']], self::onlineTranslations($client, 'nl', 'koudegolf'));

        self::signedInAs($client, 'stranger@adess.test');
        self::translate($client, $id, ['language' => 'nl', 'title' => 'Koudegolf']);
        self::assertResponseStatusCodeSame(404);
    }

    public function testTheNetworkBlogGathersEverySiteByCountryAndLanguage(): void
    {
        $client = static::createClient();
        $network = self::network();
        self::signedInAs($client, 'admin@adess.test');
        self::habilitations()->grant('admin@adess.test', $network['belgium'], 'admin');
        self::habilitations()->grant('admin@adess.test', $network['france'], 'admin');
        self::published($client, $network['belgium'], 'fr', 'Collecte à Bruxelles');
        self::published($client, $network['belgium'], 'nl', 'Inzameling in Gent');
        self::published($client, $network['france'], 'fr', 'Collecte à Lyon');
        $client->request('POST', "/api/v1/structures/{$network['france']}/publications", ['headers' => self::json(), 'json' => ['language' => 'fr', 'title' => 'Brouillon', 'body' => 'Pas encore.']]);
        $client->getCookieJar()->clear();

        $all = $client->request('GET', '/api/v1/blog', ['headers' => self::json()])->toArray();
        self::assertResponseStatusCodeSame(200);
        self::assertIsArray($all['articles']);
        self::assertSame(['Collecte à Lyon', 'Inzameling in Gent', 'Collecte à Bruxelles'], array_map(static fn (mixed $item): mixed => \is_array($item) && \is_array($item['article']) ? $item['article']['title'] : null, $all['articles']));
        self::assertSame(['BE', 'FR'], $all['countries']);
        self::assertIsArray($all['articles'][0]);
        self::assertSame(['ADESS-FR', 'FR'], [$all['articles'][0]['structureCode'], $all['articles'][0]['country']]);

        self::assertCount(2, self::blog($client, '?country=BE'));
        self::assertCount(1, self::blog($client, '?country=be&language=nl'));
        self::assertCount(2, self::blog($client, '?language=fr'));
        $client->request('GET', '/api/v1/blog?country=Belgique', ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(422);
    }

    /**
     * @param array<string, string> $input
     *
     * @return array<mixed>
     */
    private static function translate(Client $client, string $id, array $input): array
    {
        $response = $client->request('POST', "/api/v1/publications/{$id}/translations", ['headers' => self::json(), 'json' => $input]);

        return $response->getStatusCode() < 300 ? $response->toArray() : [];
    }

    /**
     * @return list<array{language: mixed, slug: mixed}>
     */
    private static function onlineTranslations(Client $client, string $language, string $slug): array
    {
        $article = $client->request('GET', "/api/v1/sites/ADESS-BE/{$language}/articles/{$slug}", ['headers' => self::json()])->toArray();
        self::assertIsArray($article['translations']);

        return array_values(array_map(static fn (mixed $translation): array => \is_array($translation) ? ['language' => $translation['language'], 'slug' => $translation['slug']] : ['language' => null, 'slug' => null], $article['translations']));
    }

    private static function published(Client $client, string $structure, string $language, string $title): void
    {
        $written = $client->request('POST', "/api/v1/structures/{$structure}/publications", ['headers' => self::json(), 'json' => ['language' => $language, 'title' => $title, 'body' => 'Texte']])->toArray();
        self::assertIsString($written['id']);
        $client->request('POST', "/api/v1/publications/{$written['id']}/transitions", ['headers' => self::json(), 'json' => ['transition' => 'publish']]);
        self::assertResponseStatusCodeSame(200);
    }

    /**
     * @return array<mixed>
     */
    private static function blog(Client $client, string $query): array
    {
        $blog = $client->request('GET', '/api/v1/blog'.$query, ['headers' => self::json()])->toArray();
        self::assertIsArray($blog['articles']);

        return $blog['articles'];
    }
}
