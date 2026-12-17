<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Form\Knowledge;

use Symfony\Component\Validator\Constraints as Assert;

final class ArticleData
{
    #[Assert\NotBlank]
    public ?string $structure = null;

    #[Assert\NotBlank]
    #[Assert\Length(max: 120)]
    public string $title = '';

    #[Assert\NotBlank]
    #[Assert\Length(max: 20000)]
    public string $content = '';

    public string $level = 'members';
}
