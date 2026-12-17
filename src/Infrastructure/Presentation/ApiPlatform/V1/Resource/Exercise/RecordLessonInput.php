<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Exercise;

use Symfony\Component\Validator\Constraints as Assert;

final class RecordLessonInput
{
    #[Assert\Choice(choices: ['strength', 'improvement'])]
    public string $kind = 'improvement';

    #[Assert\NotBlank]
    #[Assert\Length(max: 5000)]
    public string $content = '';
}
