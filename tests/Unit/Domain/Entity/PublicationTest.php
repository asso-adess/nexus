<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Entity;

use App\Domain\Entity\Publication;
use App\Domain\Entity\Structure;
use App\Domain\Exception\Publication\InvalidPublicationException;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Publication\PublicationId;
use App\Domain\ValueObject\Publication\PublicationStatus;
use App\Domain\ValueObject\Shared\Label;
use App\Domain\ValueObject\Shared\LanguageCode;
use App\Domain\ValueObject\Shared\LanguageList;
use App\Domain\ValueObject\Shared\Text;
use App\Domain\ValueObject\Structure\StructureCode;
use App\Domain\ValueObject\Structure\StructureId;
use PHPUnit\Framework\TestCase;

final class PublicationTest extends TestCase
{
    public function testAPublicationIsWrittenInALanguageOfTheStructureThenPublishedOnce(): void
    {
        $publication = Publication::write(PublicationId::make('p'), self::structure(), new LanguageCode('nl'), new Label('Nieuws'), new Text('Tekst'), AccountId::make('a'), new \DateTimeImmutable('2026-12-01'));
        self::assertSame(PublicationStatus::Draft, $publication->status());
        self::assertNull($publication->publishedAt());

        $publication->publish(AccountId::make('admin'), new \DateTimeImmutable('2026-12-02'));
        self::assertSame(PublicationStatus::Published, $publication->status());
        self::assertSame('admin', $publication->publishedBy()?->value());
        self::assertEquals(new \DateTimeImmutable('2026-12-02'), $publication->publishedAt());

        $this->expectException(InvalidPublicationException::class);
        $publication->publish(AccountId::make('admin'), new \DateTimeImmutable());
    }

    public function testALanguageTheStructureDoesNotOfferIsRefused(): void
    {
        $this->expectException(InvalidPublicationException::class);
        Publication::write(PublicationId::make('p'), self::structure(), new LanguageCode('en'), new Label('News'), new Text('Text'), AccountId::make('a'), new \DateTimeImmutable());
    }

    private static function structure(): Structure
    {
        return Structure::international(StructureId::make('s'), new StructureCode('ADESS-BE'), new Label('ADESS Belgique'), new LanguageList(['fr', 'nl']), new \DateTimeImmutable());
    }
}
