<?php

declare(strict_types=1);

namespace App\Application\UseCase\Publication\TranslatePublication;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class TranslatePublicationRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
        public string $publicationId,
        public string $language,
        public string $title,
        public ?string $slug = null,
    ) {}
}
