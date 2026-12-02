<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Publication;

use Symfony\Component\Validator\Constraints as Assert;

final class MovePublicationInput
{
    #[Assert\Choice(choices: ['submit', 'request_changes', 'publish', 'schedule', 'unschedule', 'unpublish'])]
    public string $transition = '';

    /**
     * ISO 8601 date the article goes online (schedule only).
     */
    #[Assert\DateTime(format: \DateTimeInterface::ATOM)]
    public ?string $publishAt = null;
}
