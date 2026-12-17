<?php

declare(strict_types=1);

namespace App\Tests\Behat\Context;

use Behat\Behat\Context\Context;
use Behat\Gherkin\Node\PyStringNode;
use Behat\Gherkin\Node\TableNode;
use Behat\Step\Then;
use Behat\Step\When;

/**
 * Generic JSON API steps, in French (ADR 0018).
 *
 * Values captured from a response (« je mémorise … sous … ») are reused in later
 * URLs and bodies with the {name} syntax. The browser keeps its cookies, so a
 * session opened by another context applies to the API requests.
 */
final readonly class ApiContext implements Context
{
    public function __construct(
        private Browser $browser,
        private SharedStorage $storage,
    ) {}

    public function interpolate(string $text): string
    {
        $variables = $this->storage->all();
        $text = (string) preg_replace_callback(
            '/\{J([+-]\d+)\}/',
            static fn (array $match): string => new \DateTimeImmutable('today', new \DateTimeZone('UTC'))->modify($match[1].' days')->format('Y-m-d'),
            $text,
        );

        return (string) preg_replace_callback(
            '/\{([a-zA-Z0-9_]+)\}/',
            static fn (array $match): string => $variables[$match[1]] ?? $match[0],
            $text,
        );
    }

    #[When('j\'envoie une requête :method sur :uri')]
    public function sendRequest(string $method, string $uri): void
    {
        $this->request($method, $uri);
    }

    #[When('j\'envoie une requête :method sur :uri avec le corps :')]
    public function sendRequestWithBody(string $method, string $uri, PyStringNode $body): void
    {
        $this->request($method, $uri, $this->interpolate($body->getRaw()));
    }

    public function request(string $method, string $uri, ?string $body = null): void
    {
        $server = ['HTTP_ACCEPT' => 'application/json'];
        if (null !== $body) {
            $server['CONTENT_TYPE'] = 'PATCH' === strtoupper($method) ? 'application/merge-patch+json' : 'application/json';
        }

        $this->browser->client()->request(strtoupper($method), $this->interpolate($uri), server: $server, content: $body);
    }

    #[Then('le code de réponse est :status')]
    public function assertStatus(int $status): void
    {
        $response = $this->browser->client()->getResponse();
        Expect::same($status, $response->getStatusCode(), (string) $response->getContent());
    }

    #[Then('la réponse contient :path égal à :expected')]
    public function assertJsonValue(string $path, string $expected): void
    {
        Expect::same($this->interpolate($expected), $this->stringify($this->valueAt($path)), (string) json_encode($this->json(), \JSON_UNESCAPED_UNICODE));
    }

    #[Then('la réponse contient les valeurs :')]
    public function assertJsonValues(TableNode $table): void
    {
        foreach ($table->getRows() as $row) {
            $this->assertJsonValue((string) $row[0], (string) ($row[1] ?? ''));
        }
    }

    #[Then('la réponse contient le champ :path')]
    public function assertJsonHasPath(string $path): void
    {
        $this->valueAt($path);
    }

    #[Then('la réponse ne contient pas le champ :path')]
    public function assertJsonHasNotPath(string $path): void
    {
        Expect::true(!$this->hasPath($path), \sprintf('The response should not contain "%s".', $path));
    }

    #[Then('la liste contient :count élément(s)')]
    public function assertCount(int $count): void
    {
        $data = $this->json();
        $items = $data['member'] ?? $data['hydra:member'] ?? $data;
        Expect::true(\is_array($items), 'The response is not a list.');
        \assert(\is_array($items));
        Expect::same($count, \count($items), (string) json_encode($data, \JSON_UNESCAPED_UNICODE));
    }

    #[Then('je mémorise :path sous :name')]
    public function rememberValue(string $path, string $name): void
    {
        $this->storage->set($name, $this->stringify($this->valueAt($path)));
    }

    /**
     * @return array<mixed>
     */
    public function json(): array
    {
        $content = (string) $this->browser->client()->getResponse()->getContent();
        $data = json_decode($content, true, 512, \JSON_THROW_ON_ERROR);
        Expect::true(\is_array($data), 'The response is not a JSON object: '.$content);
        \assert(\is_array($data));

        return $data;
    }

    public function valueAt(string $path): mixed
    {
        $current = $this->json();
        foreach (explode('.', $path) as $segment) {
            if (!\is_array($current) || !\array_key_exists($segment, $current)) {
                throw new \RuntimeException(\sprintf('Missing "%s" in %s', $path, json_encode($this->json(), \JSON_UNESCAPED_UNICODE)));
            }
            $current = $current[$segment];
        }

        return $current;
    }

    private function hasPath(string $path): bool
    {
        $current = $this->json();
        foreach (explode('.', $path) as $segment) {
            if (!\is_array($current) || !\array_key_exists($segment, $current)) {
                return false;
            }
            $current = $current[$segment];
        }

        return true;
    }

    private function stringify(mixed $value): string
    {
        return match (true) {
            null === $value => 'null',
            true === $value => 'true',
            false === $value => 'false',
            \is_scalar($value) => (string) $value,
            default => (string) json_encode($value, \JSON_UNESCAPED_UNICODE | \JSON_UNESCAPED_SLASHES),
        };
    }
}
