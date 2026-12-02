<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Theme;

use Symfony\Component\Validator\Constraints as Assert;

final class CreateThemeInput extends UpdateThemeInput
{
    #[Assert\NotBlank]
    #[Assert\Regex('/^[a-z0-9][a-z0-9-]{1,59}$/')]
    public string $code = '';
}
