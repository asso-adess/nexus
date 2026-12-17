<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Form\Exercise;

use Symfony\Component\Validator\Constraints as Assert;

final class LessonData
{
    public string $kind = 'improvement';

    #[Assert\NotBlank]
    #[Assert\Length(max: 5000)]
    public string $content = '';
}
