<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Document;

use Symfony\Component\Validator\Constraints as Assert;

final class RenameDocumentInput
{
    #[Assert\NotBlank]
    #[Assert\Length(max: 50)]
    public string $reference = '';

    #[Assert\NotBlank]
    #[Assert\Length(max: 200)]
    public string $title = '';

    #[Assert\Length(max: 100)]
    public ?string $classification = null;
}
