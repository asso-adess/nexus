<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Entity;

use App\Domain\Entity\ActivityLogEntry;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Activity\ActivityLogEntryId;
use App\Domain\ValueObject\Contribution\ContributionId;
use App\Domain\ValueObject\Contribution\Duration;
use App\Domain\ValueObject\Shared\Day;
use App\Domain\ValueObject\Shared\Label;
use PHPUnit\Framework\TestCase;

final class ActivityLogEntryTest extends TestCase
{
    public function testOnlyValidatedContributionsCount(): void
    {
        $validated = ActivityLogEntry::fromValidatedContribution(ActivityLogEntryId::make('1'), AccountId::make('lea'), ContributionId::make('c'), new Label('Accueil'), new Duration(90), new \DateTimeImmutable('2026-12-01 10:00'));
        $personal = ActivityLogEntry::personal(ActivityLogEntryId::make('2'), AccountId::make('lea'), new Day('2026-11-30'), new Label('Formation'), new Duration(60), new \DateTimeImmutable());

        self::assertTrue($validated->isValidated());
        self::assertSame('2026-12-01', $validated->day()->value());
        self::assertFalse($personal->isValidated());
        self::assertNull($personal->contributionId());
    }
}
