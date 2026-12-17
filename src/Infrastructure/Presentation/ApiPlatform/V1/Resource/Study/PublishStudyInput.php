<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Study;

use Symfony\Component\Validator\Constraints as Assert;

final class PublishStudyInput
{
    #[Assert\Choice(choices: ['public', 'members', 'structure', 'restricted'])]
    public string $level = 'members';
}
