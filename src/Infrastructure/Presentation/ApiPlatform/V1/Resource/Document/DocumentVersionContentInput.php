<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Document;

use Symfony\Component\Validator\Constraints as Assert;

/**
 * The text of a new version, or of a preparatory version being rewritten.
 */
final class DocumentVersionContentInput
{
    #[Assert\NotBlank]
    #[Assert\Length(max: 20000)]
    public string $content = '';
}
