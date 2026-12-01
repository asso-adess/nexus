<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Preference;

use App\Domain\ReadModel\Preference\PreferencesDetails;

final readonly class PreferencesOutput
{
    public function __construct(
        public string $digestFrequency,
        public ?int $quietFrom,
        public ?int $quietUntil,
        public string $availability,
    ) {}

    public static function fromReadModel(PreferencesDetails $preferences): self
    {
        return new self($preferences->digestFrequency, $preferences->quietFrom, $preferences->quietUntil, $preferences->availability);
    }
}
