<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Mandate;

use Symfony\Component\Validator\Constraints as Assert;

final class GrantDelegationInput
{
    /** The delegate: an account identifier or an email address. */
    #[Assert\NotBlank]
    public string $delegate = '';

    #[Assert\NotBlank]
    public string $power = '';

    /** What the delegation is given for. */
    #[Assert\NotBlank]
    #[Assert\Length(max: 190)]
    public string $object = '';

    /** Reference of the written delegation. */
    #[Assert\NotBlank]
    #[Assert\Length(max: 190)]
    public string $reference = '';

    #[Assert\NotBlank]
    #[Assert\Date]
    public string $startsOn = '';

    #[Assert\NotBlank]
    #[Assert\Date]
    public string $endsOn = '';
}
