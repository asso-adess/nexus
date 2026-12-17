<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Account;

final readonly class RecoveryCodesOutput
{
    /**
     * @param list<string> $recoveryCodes shown once
     */
    public function __construct(
        public array $recoveryCodes,
    ) {}
}
