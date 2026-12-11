<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Ai;

use Symfony\Component\Validator\Constraints as Assert;

final class SwitchAiInput
{
    #[Assert\NotNull]
    public ?bool $enabled = null;
}
