<?php

declare(strict_types=1);

namespace App\Tests\Api\Publication;

use ApiPlatform\Test\ApiTestCase;
use ApiPlatform\Test\Client;
use App\Tests\Api\AuthenticationTrait;
use App\Tests\Api\DatabaseResetTrait;

final class BlogTaxonomyApiTest extends ApiTestCase
{
    use AuthenticationTrait;
    use DatabaseResetTrait;

    protected static ?bool $alwaysBootKernel = true;

    public function testAdministratorsCreateCategoriesThatAnyoneLists(): void
    {
        $client = static::createClient();
        $network = self::network();
        $url = "/api/v1/structures/{$network['belgium']}/blog-categories";
        $category = ['names' => ['fr' => 'Prévention', 'nl' => 'Preventie']];

        $client->request('POST', $url, ['headers' => self::json(), 'json' => $category]);
        self::assertResponseStatusCodeSame(401);
        self::signedInAs($client, 'coord@adess.test');
        self::habilitations()->grant('coord@adess.test', $network['belgium'], 'coordinator');
        $client->request('POST', $url, ['headers' => self::json(), 'json' => $category]);
        self::assertResponseStatusCodeSame(403);

        self::signedInAs($client, 'admin@adess.test');
        self::habilitations()->grant('admin@adess.test', $network['belgium'], 'admin');
        $created = $client->request('POST', $url, ['headers' => self::json(), 'json' => $category])->toArray();
        self::assertResponseStatusCodeSame(201);
        self::assertSame(['prevention', 'Prévention', ['fr' => 'Prévention', 'nl' => 'Preventie']], [$created['slug'], $created['name'], $created['names']]);
        $client->request('POST', $url, ['headers' => self::json(), 'json' => $category]);
        self::assertResponseStatusCodeSame(409);
        $client->request('POST', $url, ['headers' => self::json(), 'json' => ['names' => ['en' => 'Prevention'], 'slug' => 'prevention-en']]);
        self::assertResponseStatusCodeSame(422);
        $client->request('POST', $url, ['headers' => self::json(), 'json' => ['names' => []]]);
        self::assertResponseStatusCodeSame(422);
        $client->request('POST', '/api/v1/structures/00000000-0000-7000-8000-000000000000/blog-categories', ['headers' => self::json(), 'json' => $category]);
        self::assertResponseStatusCodeSame(404);

        $client->getCookieJar()->clear();
        self::assertCount(1, $client->request('GET', $url, ['headers' => self::json()])->toArray());
        self::assertResponseStatusCodeSame(200);
    }

    public function testArticlesAreFiledByCategoryTagAndAuthorAndLinkToRelatedOnes(): void
    {
        $client = static::createClient();
        $network = self::network();
        self::signedInAs($client, 'admin@adess.test');
        self::habilitations()->grant('admin@adess.test', $network['belgium'], 'admin');
        $categoryId = $client->request('POST', "/api/v1/structures/{$network['belgium']}/blog-categories", ['headers' => self::json(), 'json' => ['names' => ['fr' => 'Prévention']]])->toArray()['id'];
        self::assertIsString($categoryId);
        self::habilitations()->grant('admin@adess.test', $network['france'], 'admin');
        $foreignId = $client->request('POST', "/api/v1/structures/{$network['france']}/blog-categories", ['headers' => self::json(), 'json' => ['names' => ['fr' => 'Autre']]])->toArray()['id'];
        self::assertIsString($foreignId);

        $url = "/api/v1/structures/{$network['belgium']}/publications";
        $articles = [
            ['title' => 'Gestes qui sauvent', 'categoryId' => $categoryId, 'tags' => ['secours', 'ecole']],
            ['title' => 'Canicule', 'categoryId' => $categoryId, 'tags' => []],
            ['title' => 'Inondations', 'categoryId' => null, 'tags' => ['ecole']],
            ['title' => 'Assemblée générale', 'categoryId' => null, 'tags' => []],
        ];
        foreach ($articles as $article) {
            $written = $client->request('POST', $url, ['headers' => self::json(), 'json' => ['language' => 'fr', 'body' => 'Texte'] + $article])->toArray();
            self::assertResponseStatusCodeSame(201);
            self::assertIsString($written['id']);
            $client->request('POST', "/api/v1/publications/{$written['id']}/publish", ['headers' => self::json()]);
        }
        $client->request('POST', $url, ['headers' => self::json(), 'json' => ['language' => 'fr', 'title' => 'X', 'body' => 'Texte', 'categoryId' => '00000000-0000-7000-8000-000000000000']]);
        self::assertResponseStatusCodeSame(404);
        $client->request('POST', $url, ['headers' => self::json(), 'json' => ['language' => 'fr', 'title' => 'X', 'body' => 'Texte', 'categoryId' => $foreignId]]);
        self::assertResponseStatusCodeSame(404);
        $client->request('POST', $url, ['headers' => self::json(), 'json' => ['language' => 'fr', 'title' => 'X', 'body' => 'Texte', 'tags' => ['Pas un tag']]]);
        self::assertResponseStatusCodeSame(422);
        $client->request('POST', $url, ['headers' => self::json(), 'json' => ['language' => 'fr', 'title' => 'X', 'body' => 'Texte', 'tags' => array_map(static fn (int $i): string => 'tag'.$i, range(1, 11))]]);
        self::assertResponseStatusCodeSame(422);

        $client->getCookieJar()->clear();
        self::assertSiteLists($client, '?category=prevention', ['Canicule', 'Gestes qui sauvent'], 'Prévention');
        self::assertSiteLists($client, '?tag=ecole', ['Inondations', 'Gestes qui sauvent'], 'ecole');
        self::assertSiteLists($client, '', ['Assemblée générale', 'Inondations', 'Canicule', 'Gestes qui sauvent'], null);
        $client->request('GET', '/api/v1/sites/ADESS-BE/fr?category=inconnue', ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(404);
        $client->request('GET', '/api/v1/sites/ADESS-BE/fr?author=00000000-0000-7000-8000-000000000000', ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(404);

        $page = $client->request('GET', '/api/v1/sites/ADESS-BE/fr/articles/gestes-qui-sauvent', ['headers' => self::json()])->toArray();
        self::assertIsArray($page['article']);
        self::assertIsArray($page['article']['category']);
        self::assertSame(['Prévention', ['secours', 'ecole'], 'Membre admin@adess.test'], [$page['article']['category']['name'], $page['article']['tags'], $page['article']['authorName']]);
        self::assertIsArray($page['related']);
        self::assertSame(['Inondations', 'Canicule'], array_map(static fn (mixed $related): mixed => \is_array($related) ? $related['title'] : null, $page['related']));

        $authorId = $page['article']['authorId'];
        self::assertIsString($authorId);
        self::assertSiteLists($client, '?author='.$authorId, ['Assemblée générale', 'Inondations', 'Canicule', 'Gestes qui sauvent'], 'Membre admin@adess.test');
    }

    /**
     * @param list<string> $titles
     */
    private static function assertSiteLists(Client $client, string $query, array $titles, ?string $filterLabel): void
    {
        $site = $client->request('GET', '/api/v1/sites/ADESS-BE/fr'.$query, ['headers' => self::json()])->toArray();
        self::assertResponseStatusCodeSame(200);
        self::assertIsArray($site['publications']);
        self::assertSame($titles, array_map(static fn (mixed $publication): mixed => \is_array($publication) ? $publication['title'] : null, $site['publications']));
        self::assertSame($filterLabel, $site['filterLabel']);
    }
}
