<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Form\Study;

use Symfony\Component\Validator\Constraints as Assert;

final class StudyData
{
    #[Assert\NotBlank]
    #[Assert\Length(max: 160)]
    public string $title = '';

    #[Assert\NotBlank]
    #[Assert\Length(max: 5000)]
    public string $problem = '';
}
