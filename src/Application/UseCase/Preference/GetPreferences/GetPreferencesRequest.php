<?php

declare(strict_types=1);

namespace App\Application\UseCase\Preference\GetPreferences;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class GetPreferencesRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
    ) {}
}
