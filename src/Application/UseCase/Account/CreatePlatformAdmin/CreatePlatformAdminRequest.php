<?php

declare(strict_types=1);

namespace App\Application\UseCase\Account\CreatePlatformAdmin;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class CreatePlatformAdminRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $email,
        public string $displayName,
        #[\SensitiveParameter]
        public string $password,
        public string $preferredLanguage = 'fr',
    ) {}
}
