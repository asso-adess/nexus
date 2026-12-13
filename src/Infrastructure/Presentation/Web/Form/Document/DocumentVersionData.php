<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Form\Document;

use Symfony\Component\Validator\Constraints as Assert;

/**
 * The text of the preparatory version of a document: a new version, or the one being written.
 */
final class DocumentVersionData
{
    #[Assert\NotBlank]
    #[Assert\Length(max: 20000)]
    public string $content = '';
}
