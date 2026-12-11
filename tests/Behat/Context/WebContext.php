<?php

declare(strict_types=1);

namespace App\Tests\Behat\Context;

use App\Infrastructure\Persistence\Doctrine\Fixtures\DemoImages;
use App\Infrastructure\Security\Totp\Rfc6238OneTimePassword;
use Behat\Behat\Context\Context;
use Behat\Step\Given;
use Behat\Step\Then;
use Behat\Step\When;
use Symfony\Component\DomCrawler\Field\FileFormField;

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

    /** @var array<string, string> files to upload, by field */
    private array $files = [];

    public function __construct(
        private readonly Browser $browser,
        private readonly ApiContext $api,
        private readonly SharedStorage $storage,
    ) {}

    #[Given('je suis sur la page :uri')]
    #[When('je visite la page :uri')]
    public function visit(string $uri): void
    {
        $this->fields = [];
        $this->browser->client()->request('GET', $this->api->interpolate($uri));
    }

    #[Then('je mémorise l\'adresse de la page sous :name')]
    public function rememberPage(string $name): void
    {
        $this->storage->set($name, (string) parse_url($this->browser->client()->getRequest()->getUri(), \PHP_URL_PATH));
    }

    #[When('je clique sur le lien :text')]
    public function clickLink(string $text): void
    {
        $this->fields = [];
        $this->browser->client()->clickLink($text);
    }

    #[When('je remplis :field avec :value')]
    public function fill(string $field, string $value): void
    {
        $this->fields[$field] = $this->api->interpolate($value);
    }

    /**
     * Plays the authenticator application: the secret is read on the activation page, then each
     * code is the one of the next time step, so that no code is ever reused.
     */
    #[When('je remplis :field avec le code de mon application d\'authentification')]
    public function fillOneTimePassword(string $field): void
    {
        $shown = $this->browser->client()->getCrawler()->filter('[data-testid="secret"]');
        if ($shown->count() > 0) {
            $this->storage->set('totp_secret', trim($shown->text()));
            $this->storage->set('totp_uses', '0');
        }
        $secret = $this->storage->get('totp_secret');
        $uses = (int) $this->storage->get('totp_uses');
        $this->storage->set('totp_uses', (string) ($uses + 1));
        $this->fields[$field] = Rfc6238OneTimePassword::code(Rfc6238OneTimePassword::base32Decode($secret), intdiv(time(), 30) + min($uses, 1));
    }

    #[When('je joins une image de :width par :height pixels dans :field')]
    public function attachImage(int $width, int $height, string $field): void
    {
        $base = tempnam(sys_get_temp_dir(), 'behat');
        @unlink($base);
        $path = $base.'.png';
        file_put_contents($path, DemoImages::png($width, $height, [230, 57, 70], [29, 53, 87], [241, 250, 238]));
        $this->files[$field] = $path;
    }

    #[When('je sélectionne :value dans :field')]
    public function select(string $value, string $field): void
    {
        $this->fill($field, $value);
    }

    #[When('je soumets le formulaire avec le bouton :button')]
    public function submit(string $button): void
    {
        $form = $this->browser->client()->getCrawler()->selectButton($button)->form();
        foreach ($this->fields as $field => $value) {
            $name = $this->fieldName($field);
            $form[$name]->setValue($this->optionValue($name, $value)); // @phpstan-ignore method.nonObject
        }
        foreach ($this->files as $field => $path) {
            $input = $form[$this->fieldName($field)];
            Expect::true($input instanceof FileFormField, $field.' is not a file field.');
            \assert($input instanceof FileFormField);
            $input->upload($path);
        }
        $this->fields = [];
        $this->browser->client()->submit($form);
        array_map(static fn (string $path): bool => @unlink($path), $this->files);
        $this->files = [];
    }

    #[Then('je vois :text')]
    public function assertSee(string $text): void
    {
        $text = $this->api->interpolate($text);
        if (!str_contains($this->pageText(), $text)) {
            throw new \RuntimeException(\sprintf('"%s" not found in the page (%d): %s', $text, $this->browser->client()->getResponse()->getStatusCode(), mb_substr($this->pageText(), 0, 1500)));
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
        Expect::same($status, $this->browser->client()->getResponse()->getStatusCode());
    }

    #[Then('le titre de la page contient :text')]
    public function assertTitle(string $text): void
    {
        Expect::true(str_contains($this->browser->client()->getCrawler()->filter('title')->text(), $text), 'Title does not contain '.$text);
    }

    private function pageText(): string
    {
        $crawler = $this->browser->client()->getCrawler();

        return 0 === $crawler->filter('body')->count()
            ? (string) $this->browser->client()->getResponse()->getContent()
            : preg_replace('/\s+/u', ' ', $crawler->filter('body')->text()) ?? '';
    }

    /**
     * The value of the option of a select shown with this text (or starting with it), or the text itself.
     */
    private function optionValue(string $name, string $value): string
    {
        $prefixed = null;
        foreach ($this->browser->client()->getCrawler()->filter(\sprintf('select[name="%s"] option', $name)) as $option) {
            if (!$option instanceof \DOMElement) {
                continue;
            }
            if (trim($option->textContent) === $value) {
                return $option->getAttribute('value');
            }
            if (null === $prefixed && '' !== $value && str_starts_with(trim($option->textContent), $value)) {
                $prefixed = $option->getAttribute('value');
            }
        }

        return $prefixed ?? $value;
    }

    /**
     * Resolves a field from its label text, its id or its name.
     */
    private function fieldName(string $field): string
    {
        $crawler = $this->browser->client()->getCrawler();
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
