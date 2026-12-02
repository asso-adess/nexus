<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Entity;

use App\Domain\Entity\BlogCategory;
use App\Domain\Entity\Publication;
use App\Domain\Entity\Structure;
use App\Domain\Exception\Publication\InvalidPublicationException;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Blog\BlogCategoryId;
use App\Domain\ValueObject\Publication\PublicationId;
use App\Domain\ValueObject\Publication\PublicationStatus;
use App\Domain\ValueObject\Shared\Label;
use App\Domain\ValueObject\Shared\LanguageCode;
use App\Domain\ValueObject\Shared\LanguageList;
use App\Domain\ValueObject\Shared\LocalizedLabels;
use App\Domain\ValueObject\Shared\Slug;
use App\Domain\ValueObject\Shared\SlugList;
use App\Domain\ValueObject\Shared\Text;
use App\Domain\ValueObject\Structure\StructureCode;
use App\Domain\ValueObject\Structure\StructureId;
use PHPUnit\Framework\TestCase;

final class PublicationTest extends TestCase
{
    public function testAPublicationIsWrittenInALanguageOfTheStructureThenPublishedOnce(): void
    {
        $publication = Publication::write(PublicationId::make('p'), self::structure(), new LanguageCode('nl'), new Label('Nieuws'), new Slug('nieuws'), new Text('Tekst'), AccountId::make('a'), new \DateTimeImmutable('2026-12-01'));
        self::assertSame(PublicationStatus::Draft, $publication->status());
        self::assertNull($publication->publishedAt());
        self::assertSame('nieuws', $publication->slug()->value());
        self::assertNull($publication->metaTitle());
        $publication->describeForSearchEngines(new Label('Nieuws van ADESS', 70), new Label('Alles over de inzameling', 160));
        self::assertSame('Nieuws van ADESS', $publication->metaTitle()?->value());
        self::assertSame('Alles over de inzameling', $publication->metaDescription()?->value());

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
        Publication::write(PublicationId::make('p'), self::structure(), new LanguageCode('en'), new Label('News'), new Slug('news'), new Text('Text'), AccountId::make('a'), new \DateTimeImmutable());
    }

    public function testAnArticleIsFiledInACategoryOfItsStructureAndTagged(): void
    {
        $publication = self::article();
        $category = BlogCategory::create(BlogCategoryId::make('c'), self::structure(), new Slug('prevention'), new LocalizedLabels(['fr' => 'Prévention']), new \DateTimeImmutable());

        $publication->classify($category, new SlugList(['ecole', 'secours', 'ecole']));
        self::assertSame('c', $publication->categoryId()?->value());
        self::assertSame(['ecole', 'secours'], $publication->tags()->values());

        $publication->classify(null, SlugList::none());
        self::assertNull($publication->categoryId());
        self::assertCount(0, $publication->tags());
    }

    public function testACategoryOfAnotherStructureIsRefused(): void
    {
        $other = Structure::international(StructureId::make('other'), new StructureCode('ADESS-FR'), new Label('ADESS France'), new LanguageList(['fr']), new \DateTimeImmutable());
        $category = BlogCategory::create(BlogCategoryId::make('c'), $other, new Slug('prevention'), new LocalizedLabels(['fr' => 'Prévention']), new \DateTimeImmutable());

        $this->expectException(InvalidPublicationException::class);
        self::article()->classify($category, SlugList::none());
    }

    public function testAnArticleHasAtMostTenTags(): void
    {
        $this->expectException(InvalidPublicationException::class);
        self::article()->classify(null, new SlugList(array_map(static fn (int $i): string => 'tag'.$i, range(1, 11))));
    }

    private static function article(): Publication
    {
        return Publication::write(PublicationId::make('p'), self::structure(), new LanguageCode('fr'), new Label('Nouvelles'), new Slug('nouvelles'), new Text('Texte'), AccountId::make('a'), new \DateTimeImmutable());
    }

    private static function structure(): Structure
    {
        return Structure::international(StructureId::make('s'), new StructureCode('ADESS-BE'), new Label('ADESS Belgique'), new LanguageList(['fr', 'nl']), new \DateTimeImmutable());
    }
}
