<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Ai;

/**
 * What a language model answered, which provider answered, and how many usage units it cost
 * (tokens when the provider reports them).
 */
final readonly class Completion
{
    public function __construct(
        public string $text,
        public string $provider,
        public int $units,
    ) {}
}
