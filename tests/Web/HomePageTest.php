<?php

declare(strict_types=1);

namespace App\Tests\Web;

use App\Tests\Api\DatabaseResetTrait;
use App\Tests\Support\AccountFactory;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class HomePageTest extends WebTestCase
{
    use DatabaseResetTrait;

    public function testTheRootRedirectsToTheVisitorsLanguage(): void
    {
        $client = static::createClient();

        $client->request('GET', '/', server: ['HTTP_ACCEPT_LANGUAGE' => 'fr-FR,fr;q=0.9']);
        self::assertResponseRedirects('/fr/');

        $client->request('GET', '/', server: ['HTTP_ACCEPT_LANGUAGE' => 'en-GB,en;q=0.9']);
        self::assertResponseRedirects('/en/');

        $client->request('GET', '/', server: ['HTTP_ACCEPT_LANGUAGE' => 'de-DE']);
        self::assertResponseRedirects('/fr/');
    }

    public function testTheHomePageExistsInFrenchAndEnglish(): void
    {
        $client = static::createClient();

        $client->request('GET', '/fr/');
        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h1', "L'écosystème ADESS");
        self::assertSelectorExists('html[lang="fr"]');

        $client->request('GET', '/en/');
        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h1', 'The ADESS ecosystem');
    }

    public function testEachComponentTileLeadsToItsPages(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/fr/');

        $links = $crawler->filter('.card-link h3 a')->each(static fn ($link): string => (string) $link->attr('href'));
        self::assertSame(['/fr/blog', '/fr/reseau', '/fr/mon-espace', '/fr/connaissances', '/fr/reseau', '/fr/cerveau', '/fr/reseau', 'https://github.com/asso-adess/nexus', '/fr/reseau'], $links, 'The back office leads visitors to the network.');

        $client->clickLink('ADESS Knowledge');
        self::assertResponseIsSuccessful();
        self::assertRouteSame('knowledge_list');
    }

    public function testThePlatformAdministratorReachesTheBackOfficeFromItsTile(): void
    {
        $client = static::createClient();
        $factory = self::getContainer()->get(AccountFactory::class); // @phpstan-ignore symfonyContainer.serviceNotFound
        \assert($factory instanceof AccountFactory);
        $factory->create('admin@adess.test', 'Ada Admin', platformAdmin: true);
        $client->loginUser($factory->securityUser('admin@adess.test'));

        $client->request('GET', '/fr/');
        $client->clickLink('Back-office');

        self::assertResponseIsSuccessful();
        self::assertRouteSame('admin_dashboard');
    }

    public function testAnUnsupportedLanguageIsNotFound(): void
    {
        $client = static::createClient();
        $client->request('GET', '/de/');

        self::assertResponseStatusCodeSame(404);
    }
}
