<?php

declare(strict_types=1);

namespace App\Tests\Web;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class HomePageTest extends WebTestCase
{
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

    public function testAnUnsupportedLanguageIsNotFound(): void
    {
        $client = static::createClient();
        $client->request('GET', '/de/');

        self::assertResponseStatusCodeSame(404);
    }
}
