<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Preference;

use App\Domain\Entity\MemberPreferences;

final readonly class PreferencesDetails
{
    public function __construct(
        public string $digestFrequency,
        public ?int $quietFrom,
        public ?int $quietUntil,
        public string $availability,
    ) {}

    public static function of(MemberPreferences $preferences): self
    {
        return new self($preferences->digestFrequency()->value, $preferences->quietHours()?->from, $preferences->quietHours()?->until, $preferences->availability()->value);
    }
}
