<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Document;

use Symfony\Component\Validator\Constraints as Assert;

final class ChangeDocumentVersionStatusInput
{
    #[Assert\Choice(choices: ['approve', 'bring_into_force', 'archive'])]
    public string $transition = '';
}
