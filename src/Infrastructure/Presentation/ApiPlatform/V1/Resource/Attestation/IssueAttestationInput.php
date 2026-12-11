<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Attestation;

use Symfony\Component\Validator\Constraints as Assert;

final class IssueAttestationInput
{
    #[Assert\NotBlank]
    public string $accountId = '';
}
