<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Account;

use App\Domain\ReadModel\Account\SecondFactorEnrollment;

final readonly class SecondFactorEnrollmentOutput
{
    public function __construct(
        public string $secret,
        public string $provisioningUri,
    ) {}

    public static function fromReadModel(SecondFactorEnrollment $enrollment): self
    {
        return new self($enrollment->secret, $enrollment->provisioningUri);
    }
}
