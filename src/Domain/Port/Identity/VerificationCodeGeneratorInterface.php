<?php

declare(strict_types=1);

namespace App\Domain\Port\Identity;

use App\Domain\ValueObject\Attestation\VerificationCode;

/**
 * Draws unpredictable verification codes (cryptographically secure randomness).
 */
interface VerificationCodeGeneratorInterface
{
    public function generate(): VerificationCode;
}
