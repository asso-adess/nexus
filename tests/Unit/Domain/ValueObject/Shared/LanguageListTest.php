<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\ValueObject\Shared;

use App\Domain\Exception\InvalidValueException;
use App\Domain\ValueObject\Shared\LanguageCode;
use App\Domain\ValueObject\Shared\LanguageList;
use PHPUnit\Framework\TestCase;

final class LanguageListTest extends TestCase
{
    public function testTheFirstLanguageIsTheDefaultAndDuplicatesAreRemoved(): void
    {
        $languages = new LanguageList(['FR', 'en', 'fr']);

        self::assertSame(['fr', 'en'], $languages->codes());
        self::assertSame('fr', $languages->default()->value());
        self::assertTrue($languages->contains(new LanguageCode('en')));
        self::assertFalse($languages->contains(new LanguageCode('de')));
        self::assertSame('fr,en', (string) $languages);
        self::assertSame(['fr', 'en'], LanguageList::fromString('fr,en')->codes());
    }

    public function testItCannotBeEmpty(): void
    {
        $this->expectException(InvalidValueException::class);
        new LanguageList([]);
    }

    public function testItRejectsAMalformedCode(): void
    {
        $this->expectException(InvalidValueException::class);
        new LanguageList(['french']);
    }
}
