<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Mission;

use Symfony\Component\Validator\Constraints as Assert;

final class AssignVolunteerInput
{
    #[Assert\NotBlank]
    public string $accountId = '';
}
