<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Entity;

use App\Domain\Entity\MemberPreferences;
use App\Domain\Exception\InvalidValueException;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Preference\Availability;
use App\Domain\ValueObject\Preference\DigestFrequency;
use App\Domain\ValueObject\Preference\QuietHours;
use PHPUnit\Framework\TestCase;

final class MemberPreferencesTest extends TestCase
{
    public function testQuietHoursMaySpanMidnight(): void
    {
        $night = QuietHours::fromString('22-7');

        self::assertTrue($night->contains(23));
        self::assertTrue($night->contains(3));
        self::assertFalse($night->contains(7));
        self::assertTrue(new QuietHours(12, 14)->contains(13));
        self::assertFalse(new QuietHours(12, 14)->contains(14));
    }

    public function testQuietHoursAreTwoDifferentHours(): void
    {
        $this->expectException(InvalidValueException::class);
        new QuietHours(8, 8);
    }

    public function testADigestIsDueAccordingToTheFrequencyOutsideQuietHours(): void
    {
        $preferences = MemberPreferences::defaults(AccountId::make('lea'));
        $preferences->update(DigestFrequency::Daily, new QuietHours(22, 7), Availability::Limited);

        self::assertTrue($preferences->isDigestDue(new \DateTimeImmutable('2026-12-01 08:00 UTC')));
        self::assertFalse($preferences->isDigestDue(new \DateTimeImmutable('2026-12-01 23:00 UTC')));

        $preferences->digestSent(new \DateTimeImmutable('2026-12-01 08:00 UTC'));
        self::assertFalse($preferences->isDigestDue(new \DateTimeImmutable('2026-12-01 20:00 UTC')));
        self::assertTrue($preferences->isDigestDue(new \DateTimeImmutable('2026-12-02 08:00 UTC')));

        $preferences->update(DigestFrequency::Never, null, Availability::Available);
        self::assertFalse($preferences->isDigestDue(new \DateTimeImmutable('2027-01-01 08:00 UTC')));
    }
}
