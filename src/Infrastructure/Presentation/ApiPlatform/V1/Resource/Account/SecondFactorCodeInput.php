<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Account;

use Symfony\Component\Validator\Constraints as Assert;

/**
 * A code of the authenticator application, or a recovery code.
 */
final class SecondFactorCodeInput
{
    #[Assert\NotBlank]
    #[Assert\Length(max: 32)]
    public string $code = '';
}
