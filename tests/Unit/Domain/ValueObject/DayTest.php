<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\ValueObject;

use App\Domain\Exception\InvalidValueException;
use App\Domain\ValueObject\Shared\Day;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class DayTest extends TestCase
{
    public function testItComparesDays(): void
    {
        $day = new Day('2026-12-01');

        self::assertTrue($day->isBefore(new Day('2026-12-02')));
        self::assertSame(30, $day->daysUntil(new Day('2026-12-31')));
        self::assertSame(-1, $day->daysUntil(new Day('2026-11-30')));
        self::assertSame('2026-12-01', (string) Day::of(new \DateTimeImmutable('2026-12-01 23:59')));
    }

    #[DataProvider('invalidDays')]
    public function testItRejectsInvalidDays(string $value): void
    {
        $this->expectException(InvalidValueException::class);
        new Day($value);
    }

    /**
     * @return iterable<array{string}>
     */
    public static function invalidDays(): iterable
    {
        yield ['2026-02-30'];
        yield ['01/12/2026'];
        yield [''];
    }
}
