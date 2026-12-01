<?php

declare(strict_types=1);

namespace App\Tests\Behat\Context;

use Behat\Behat\Context\Context;
use Behat\Step\Given;
use Behat\Step\Then;
use Behat\Step\When;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

/**
 * Steps driving the Symfony UX pages through the kernel browser, in French (ADR 0018, ADR 0019).
 *
 * Forms are filled by label or field name and submitted by their button text,
 * like a visitor would; redirects are followed.
 */
final class WebContext implements Context
{
    /** @var array<string, string> */
    private array $fields = [];

    public function __construct(
        #[Autowire(service: 'test.client')]
        private readonly KernelBrowser $client,
        private readonly ApiContext $api,
    ) {
        $this->client->followRedirects();
    }

    #[Given('je suis sur la page :uri')]
    #[When('je visite la page :uri')]
    public function visit(string $uri): void
    {
        $this->fields = [];
        $this->client->request('GET', $this->api->interpolate($uri));
    }

    #[When('je clique sur le lien :text')]
    public function clickLink(string $text): void
    {
        $this->fields = [];
        $this->client->clickLink($text);
    }

    #[When('je remplis :field avec :value')]
    public function fill(string $field, string $value): void
    {
        $this->fields[$field] = $this->api->interpolate($value);
    }

    #[When('je sélectionne :value dans :field')]
    public function select(string $value, string $field): void
    {
        $this->fill($field, $value);
    }

    #[When('je soumets le formulaire avec le bouton :button')]
    public function submit(string $button): void
    {
        $form = $this->client->getCrawler()->selectButton($button)->form();
        foreach ($this->fields as $field => $value) {
            $name = $this->fieldName($field);
            $form[$name]->setValue($value); // @phpstan-ignore method.nonObject
        }
        $this->fields = [];
        $this->client->submit($form);
    }

    #[Then('je vois :text')]
    public function assertSee(string $text): void
    {
        $text = $this->api->interpolate($text);
        if (!str_contains($this->pageText(), $text)) {
            throw new \RuntimeException(\sprintf('"%s" not found in the page (%d): %s', $text, $this->client->getResponse()->getStatusCode(), mb_substr($this->pageText(), 0, 1500)));
        }
    }

    #[Then('je ne vois pas :text')]
    public function assertNotSee(string $text): void
    {
        $text = $this->api->interpolate($text);
        if (str_contains($this->pageText(), $text)) {
            throw new \RuntimeException(\sprintf('"%s" should not be in the page.', $text));
        }
    }

    #[Then('la page répond avec le code :status')]
    public function assertStatus(int $status): void
    {
        Expect::same($status, $this->client->getResponse()->getStatusCode());
    }

    #[Then('le titre de la page contient :text')]
    public function assertTitle(string $text): void
    {
        Expect::true(str_contains($this->client->getCrawler()->filter('title')->text(), $text), 'Title does not contain '.$text);
    }

    private function pageText(): string
    {
        $crawler = $this->client->getCrawler();

        return 0 === $crawler->filter('body')->count()
            ? (string) $this->client->getResponse()->getContent()
            : preg_replace('/\s+/u', ' ', $crawler->filter('body')->text()) ?? '';
    }

    /**
     * Resolves a field from its label text, its id or its name.
     */
    private function fieldName(string $field): string
    {
        $crawler = $this->client->getCrawler();
        foreach ($crawler->filter('label') as $label) {
            if (trim($label->textContent) === $field && $label instanceof \DOMElement && '' !== $label->getAttribute('for')) {
                $input = $crawler->filter('#'.$label->getAttribute('for'));
                if ($input->count() > 0) {
                    return (string) $input->attr('name');
                }
            }
        }
        $byId = $crawler->filter('#'.preg_replace('/[^a-zA-Z0-9_-]/', '', $field));
        if ($byId->count() > 0 && null !== $byId->attr('name')) {
            return (string) $byId->attr('name');
        }

        return $field;
    }
}
