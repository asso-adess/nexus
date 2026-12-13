<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Form\Document;

use Symfony\Component\Validator\Constraints as Assert;

/**
 * A new document (with the text of its first version), or the reference, title and
 * classification of an existing one (without text).
 */
final class DocumentData
{
    #[Assert\NotBlank]
    #[Assert\Length(max: 50)]
    public string $reference = '';

    #[Assert\NotBlank]
    #[Assert\Length(max: 200)]
    public string $title = '';

    #[Assert\Length(max: 100)]
    public ?string $classification = null;

    #[Assert\NotBlank(groups: ['creation'])]
    #[Assert\Length(max: 20000, groups: ['creation'])]
    public string $content = '';
}
