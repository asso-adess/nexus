<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Membership;

use Symfony\Component\Validator\Constraints as Assert;

final class ApplyForMembershipInput
{
    #[Assert\NotBlank]
    #[Assert\Length(max: 2000)]
    public string $motivation = '';
}
