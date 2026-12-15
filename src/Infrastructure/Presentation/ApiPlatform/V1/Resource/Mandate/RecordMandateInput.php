<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Mandate;

use Symfony\Component\Validator\Constraints as Assert;

final class RecordMandateInput
{
    /** The holder: an account identifier or an email address. */
    #[Assert\NotBlank]
    public string $account = '';

    #[Assert\NotBlank]
    public string $function = '';

    #[Assert\Choice(choices: ['acts_in_force', 'target_2027'])]
    public string $basis = 'acts_in_force';

    /** Reference of the proof of designation (minutes, decision...). */
    #[Assert\NotBlank]
    #[Assert\Length(max: 190)]
    public string $designationReference = '';

    #[Assert\NotBlank]
    #[Assert\Date]
    public string $startsOn = '';

    #[Assert\Date]
    public ?string $endsOn = null;

    public bool $signingPower = false;
}
