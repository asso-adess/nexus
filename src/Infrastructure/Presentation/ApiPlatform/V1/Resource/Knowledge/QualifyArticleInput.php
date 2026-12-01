<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Knowledge;

use Symfony\Component\Validator\Constraints as Assert;

final class QualifyArticleInput
{
    #[Assert\Choice(choices: ['submit', 'request_changes', 'validate', 'archive'])]
    public string $transition = '';
}
