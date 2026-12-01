<?php

declare(strict_types=1);

namespace App\Application\UseCase\Preference\UpdatePreferences;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class UpdatePreferencesRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
        public string $digestFrequency,
        public ?int $quietFrom,
        public ?int $quietUntil,
        public string $availability,
    ) {}
}
