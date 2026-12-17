<?php

declare(strict_types=1);

namespace App\Application\UseCase\Preference\UpdatePreferences;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Preference\PreferencesDetails;

final readonly class UpdatePreferencesResponse implements UseCaseResponseInterface
{
    public function __construct(
        public PreferencesDetails $readModel,
    ) {}
}
