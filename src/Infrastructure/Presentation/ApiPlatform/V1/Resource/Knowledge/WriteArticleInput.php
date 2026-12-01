<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Knowledge;

use Symfony\Component\Validator\Constraints as Assert;

final class WriteArticleInput
{
    #[Assert\NotBlank]
    public string $structureId = '';

    #[Assert\NotBlank]
    #[Assert\Length(max: 120)]
    public string $title = '';

    #[Assert\NotBlank]
    #[Assert\Length(max: 20000)]
    public string $content = '';

    #[Assert\Choice(choices: ['public', 'members', 'structure', 'restricted'])]
    public string $level = 'members';
}
