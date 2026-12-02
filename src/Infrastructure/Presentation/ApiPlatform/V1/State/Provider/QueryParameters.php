<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider;

/**
 * Reads the query string of a collection operation from the provider context.
 */
final readonly class QueryParameters
{
    /**
     * @param array<mixed> $filters
     */
    private function __construct(
        private array $filters,
    ) {}

    /**
     * @param array<mixed> $context
     */
    public static function fromContext(array $context): self
    {
        $filters = $context['filters'] ?? [];

        return new self(\is_array($filters) ? $filters : []);
    }

    public function string(string $name): ?string
    {
        $value = $this->filters[$name] ?? null;

        return \is_scalar($value) && '' !== (string) $value ? (string) $value : null;
    }

    public function bool(string $name): bool
    {
        return \in_array($this->string($name), ['1', 'true', 'yes'], true);
    }
}
