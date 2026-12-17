<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Form\Publication;

use Symfony\Component\Validator\Constraints as Assert;

final class BlogCategoryData
{
    /**
     * @var array<string, ?string> name by language
     */
    #[Assert\All([new Assert\Length(max: 80)])]
    public array $names = [];

    #[Assert\Regex('/^[a-z0-9][a-z0-9-]{1,59}$/')]
    public ?string $slug = null;
}
