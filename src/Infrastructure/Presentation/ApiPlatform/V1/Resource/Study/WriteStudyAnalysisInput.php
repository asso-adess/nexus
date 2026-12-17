<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Study;

use Symfony\Component\Validator\Constraints as Assert;

final class WriteStudyAnalysisInput
{
    #[Assert\NotBlank]
    #[Assert\Length(max: 20000)]
    public string $analysis = '';
}
