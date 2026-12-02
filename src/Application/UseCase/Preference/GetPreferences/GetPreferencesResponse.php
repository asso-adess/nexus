<?php

declare(strict_types=1);

namespace App\Application\UseCase\Preference\GetPreferences;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Preference\PreferencesDetails;

final readonly class GetPreferencesResponse implements UseCaseResponseInterface
{
    public function __construct(
        public PreferencesDetails $readModel,
    ) {}
}
