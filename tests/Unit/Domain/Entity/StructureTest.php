<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Entity;

use App\Domain\Entity\Structure;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Structure\InvalidStructureHierarchyException;
use App\Domain\ValueObject\Shared\CountryCode;
use App\Domain\ValueObject\Shared\Label;
use App\Domain\ValueObject\Shared\LanguageCode;
use App\Domain\ValueObject\Shared\LanguageList;
use App\Domain\ValueObject\Structure\StructureCode;
use App\Domain\ValueObject\Structure\StructureId;
use PHPUnit\Framework\TestCase;

final class StructureTest extends TestCase
{
    public function testANationalAssociationIsAttachedToTheInternationalStructure(): void
    {
        $international = self::international();
        $france = Structure::national(StructureId::make('fr'), new StructureCode('adess-fr'), new Label('ADESS France'), new CountryCode('fr'), $international, new LanguageList(['fr']), new \DateTimeImmutable());

        self::assertSame('ADESS-FR', $france->code()->value());
        self::assertSame('FR', $france->country()?->value());
        self::assertTrue($france->parentId()?->equals($international->id()));
        self::assertFalse($france->isInternational());
        self::assertTrue($france->speaks(new LanguageCode('fr')));
        self::assertFalse($france->speaks(new LanguageCode('en')));
    }

    public function testANationalAssociationCannotBeAttachedToAnotherNationalOne(): void
    {
        $france = Structure::national(StructureId::make('fr'), new StructureCode('ADESS-FR'), new Label('ADESS France'), new CountryCode('FR'), self::international(), new LanguageList(['fr']), new \DateTimeImmutable());

        $this->expectException(InvalidStructureHierarchyException::class);
        Structure::national(StructureId::make('be'), new StructureCode('ADESS-BE'), new Label('ADESS Belgique'), new CountryCode('BE'), $france, new LanguageList(['fr']), new \DateTimeImmutable());
    }

    public function testACodeMustBeShortAndStartWithALetter(): void
    {
        $this->expectException(InvalidValueException::class);
        new StructureCode('1-ADESS');
    }

    private static function international(): Structure
    {
        return Structure::international(StructureId::make('int'), new StructureCode('ADESS-INT'), new Label('ADESS International'), new LanguageList(['en', 'fr']), new \DateTimeImmutable());
    }
}
