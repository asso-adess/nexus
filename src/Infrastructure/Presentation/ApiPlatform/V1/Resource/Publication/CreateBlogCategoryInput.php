<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Publication;

use Symfony\Component\Validator\Constraints as Assert;

final class CreateBlogCategoryInput
{
    /**
     * @var array<string, string> name by language ({"fr": "Prévention"})
     */
    #[Assert\Count(min: 1)]
    #[Assert\All([new Assert\NotBlank(), new Assert\Length(max: 80)])]
    public array $names = [];

    #[Assert\Regex('/^[a-z0-9][a-z0-9-]{1,59}$/')]
    public ?string $slug = null;
}
