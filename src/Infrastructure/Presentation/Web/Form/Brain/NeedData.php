<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Form\Brain;

use Symfony\Component\Validator\Constraints as Assert;

final class NeedData
{
    #[Assert\NotBlank]
    #[Assert\Length(max: 2000)]
    public string $need = '';
}
