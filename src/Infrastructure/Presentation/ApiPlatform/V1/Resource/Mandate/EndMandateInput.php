<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Mandate;

use Symfony\Component\Validator\Constraints as Assert;

final class EndMandateInput
{
    /** Reference of the decision that ends the mandate (resignation, revocation, replacement). */
    #[Assert\NotBlank]
    #[Assert\Length(max: 190)]
    public string $reference = '';
}
