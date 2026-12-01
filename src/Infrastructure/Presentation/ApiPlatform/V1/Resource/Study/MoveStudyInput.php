<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Study;

use Symfony\Component\Validator\Constraints as Assert;

final class MoveStudyInput
{
    #[Assert\Choice(choices: ['submit', 'request_changes', 'validate'])]
    public string $transition = '';
}
