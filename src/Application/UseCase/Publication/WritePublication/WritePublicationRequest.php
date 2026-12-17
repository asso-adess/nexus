<?php

declare(strict_types=1);

namespace App\Application\UseCase\Publication\WritePublication;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class WritePublicationRequest implements UseCaseRequestInterface
{
    /**
     * @param list<string>                    $tags
     * @param list<array<string, mixed>>|null $blocks content blocks; the body (paragraphs separated by blank lines) when null
     */
    public function __construct(
        public string $actorId,
        public string $structureId,
        public string $language,
        public string $title,
        public string $body,
        public ?string $slug = null,
        public ?string $metaTitle = null,
        public ?string $metaDescription = null,
        public ?string $categoryId = null,
        public array $tags = [],
        public ?array $blocks = null,
        public ?string $excerpt = null,
        public ?string $coverId = null,
    ) {}
}
