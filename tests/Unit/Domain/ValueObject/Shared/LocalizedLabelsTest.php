<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\ValueObject\Shared;

use App\Domain\Exception\InvalidValueException;
use App\Domain\ValueObject\Shared\LanguageCode;
use App\Domain\ValueObject\Shared\LocalizedLabels;
use PHPUnit\Framework\TestCase;

final class LocalizedLabelsTest extends TestCase
{
    public function testALabelIsReadInALanguageOrInTheFirstOneItHas(): void
    {
        $labels = new LocalizedLabels(['nl' => 'Preventie', 'fr' => ' Prévention ', 'en' => '']);

        self::assertSame(['fr', 'nl'], $labels->languages());
        self::assertSame('Preventie', $labels->in(new LanguageCode('nl')));
        self::assertSame('Prévention', $labels->in(new LanguageCode('de')));
        self::assertEquals($labels, LocalizedLabels::fromString((string) $labels));
        self::assertSame('{"fr":"Prévention","nl":"Preventie"}', (string) $labels);
    }

    public function testAtLeastOneLanguageIsRequired(): void
    {
        $this->expectException(InvalidValueException::class);
        new LocalizedLabels(['fr' => ' ']);
    }

    public function testAMalformedLanguageIsRefused(): void
    {
        $this->expectException(InvalidValueException::class);
        new LocalizedLabels(['french' => 'Prévention']);
    }
}
