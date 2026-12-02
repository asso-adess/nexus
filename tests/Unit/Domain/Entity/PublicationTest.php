<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Entity;

use App\Domain\Entity\BlogCategory;
use App\Domain\Entity\Publication;
use App\Domain\Entity\Structure;
use App\Domain\Exception\Publication\InvalidPublicationException;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Blog\BlogCategoryId;
use App\Domain\ValueObject\Media\MediaId;
use App\Domain\ValueObject\Publication\ContentBlocks;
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
    public function testAPublicationIsWrittenInALanguageOfTheStructureThenPublished(): void
    {
        $publication = Publication::write(PublicationId::make('p'), self::structure(), new LanguageCode('nl'), new Label('Nieuws'), new Slug('nieuws'), ContentBlocks::fromPlainText('Tekst'), AccountId::make('a'), new \DateTimeImmutable('2026-12-01'));
        self::assertSame(PublicationStatus::Draft, $publication->status());
        self::assertNull($publication->publishedAt());
        self::assertSame('nieuws', $publication->slug()->value());
        self::assertNull($publication->metaTitle());
        $publication->describeForSearchEngines(new Label('Nieuws van ADESS', 70), new Label('Alles over de inzameling', 160));
        self::assertSame('Nieuws van ADESS', $publication->metaTitle()?->value());
        self::assertSame('Alles over de inzameling', $publication->metaDescription()?->value());

        $publication->recordPublication(AccountId::make('admin'), new \DateTimeImmutable('2026-12-02'));
        $publication->setStatus(PublicationStatus::Published);
        self::assertSame('admin', $publication->publishedBy()?->value());
        self::assertEquals(new \DateTimeImmutable('2026-12-02'), $publication->publishedAt());
        self::assertTrue($publication->isOnline(new \DateTimeImmutable('2026-12-02')));

        $publication->setStatus(PublicationStatus::Unpublished);
        self::assertFalse($publication->isOnline(new \DateTimeImmutable('2026-12-03')));
        $publication->recordPublication(AccountId::make('admin'), new \DateTimeImmutable('2026-12-10'));
        self::assertEquals(new \DateTimeImmutable('2026-12-02'), $publication->publishedAt(), 'Put back online, it keeps its first publication date.');
    }

    public function testAScheduledArticleGoesOnlineAtItsDate(): void
    {
        $publication = self::article();
        $publication->recordSchedule(AccountId::make('admin'), new \DateTimeImmutable('2026-12-10 08:00'), new \DateTimeImmutable('2026-12-01'));
        $publication->setStatus(PublicationStatus::Scheduled);

        self::assertFalse($publication->isOnline(new \DateTimeImmutable('2026-12-09')));
        self::assertTrue($publication->isOnline(new \DateTimeImmutable('2026-12-10 08:00')));

        $publication->recordPublication(AccountId::make('admin'), new \DateTimeImmutable('2026-12-05'));
        self::assertEquals(new \DateTimeImmutable('2026-12-05'), $publication->publishedAt(), 'Published before its date, it is online from now.');
    }

    public function testAScheduleCancelledForgetsItsDate(): void
    {
        $publication = self::article();
        $publication->recordSchedule(AccountId::make('admin'), new \DateTimeImmutable('2026-12-10'), new \DateTimeImmutable('2026-12-01'));
        $publication->recordUnschedule(new \DateTimeImmutable('2026-12-02'));

        self::assertNull($publication->publishedAt());
        self::assertNull($publication->publishedBy());
    }

    public function testAnArticleCannotBeScheduledInThePast(): void
    {
        $this->expectException(InvalidPublicationException::class);
        self::article()->recordSchedule(AccountId::make('admin'), new \DateTimeImmutable('2026-11-30'), new \DateTimeImmutable('2026-12-01'));
    }

    public function testARevisionChangesTitleAddressAndText(): void
    {
        $publication = self::article();
        $publication->revise(new Label('Nouveau titre'), new Slug('nouveau-titre'), ContentBlocks::fromPlainText('Nouveau texte'), new \DateTimeImmutable('2026-12-03'));

        self::assertSame(['Nouveau titre', 'nouveau-titre', 'Nouveau texte'], [$publication->title()->value(), $publication->slug()->value(), $publication->content()->plainText()]);
        self::assertEquals(new \DateTimeImmutable('2026-12-03'), $publication->updatedAt());
    }

    public function testALanguageTheStructureDoesNotOfferIsRefused(): void
    {
        $this->expectException(InvalidPublicationException::class);
        Publication::write(PublicationId::make('p'), self::structure(), new LanguageCode('en'), new Label('News'), new Slug('news'), ContentBlocks::fromPlainText('Text'), AccountId::make('a'), new \DateTimeImmutable());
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

    public function testATranslationStartsFromItsSourceAndSharesItsKey(): void
    {
        $source = self::article();
        $source->classify(null, new SlugList(['hiver']));
        $source->present(MediaId::make('m'), new Text('Intro'));

        $translation = Publication::translate(PublicationId::make('t'), $source, self::structure(), new LanguageCode('nl'), new Label('Nieuws'), new Slug('nieuws'), AccountId::make('b'), new \DateTimeImmutable());
        $again = Publication::translate(PublicationId::make('u'), $translation, self::structure(), new LanguageCode('de'), new Label('Neues'), new Slug('neues'), AccountId::make('b'), new \DateTimeImmutable());

        self::assertSame('p', $source->translationKey()->value(), 'An article starts its own group of translations.');
        self::assertSame(['p', 'p'], [$translation->translationKey()->value(), $again->translationKey()->value()]);
        self::assertSame(PublicationStatus::Draft, $translation->status());
        self::assertSame(['nl', 'Nieuws', 'Texte', ['hiver'], 'm', 'Intro'], [$translation->language()->value(), $translation->title()->value(), $translation->content()->plainText(), $translation->tags()->values(), $translation->coverId()?->value(), $translation->excerpt()?->value()]);
    }

    public function testTheSearchedTextFollowsTheTitleExcerptAndContent(): void
    {
        $publication = self::article();
        self::assertSame('nouvelles texte', $publication->searchText());

        $publication->revise(new Label('Grand froid'), new Slug('grand-froid'), ContentBlocks::fromArray([['type' => 'heading', 'text' => 'Réflexes'], ['type' => 'quote', 'text' => 'Être là.']]), new \DateTimeImmutable());
        $publication->present(null, new Text('Une nuit dehors'));

        self::assertSame('grand froid une nuit dehors reflexes etre la', $publication->searchText());
    }

    public function testATranslationIsInAnotherLanguageOfTheStructure(): void
    {
        $this->expectExceptionObject(InvalidPublicationException::sameLanguage());

        Publication::translate(PublicationId::make('t'), self::article(), self::structure(), new LanguageCode('fr'), new Label('Nouvelles'), new Slug('nouvelles-2'), AccountId::make('b'), new \DateTimeImmutable());
    }

    public function testATranslationIsInALanguageTheStructurePublishesIn(): void
    {
        $this->expectExceptionObject(InvalidPublicationException::languageNotOffered());

        Publication::translate(PublicationId::make('t'), self::article(), self::structure(), new LanguageCode('it'), new Label('Notizie'), new Slug('notizie'), AccountId::make('b'), new \DateTimeImmutable());
    }

    private static function article(): Publication
    {
        return Publication::write(PublicationId::make('p'), self::structure(), new LanguageCode('fr'), new Label('Nouvelles'), new Slug('nouvelles'), ContentBlocks::fromPlainText('Texte'), AccountId::make('a'), new \DateTimeImmutable());
    }

    private static function structure(): Structure
    {
        return Structure::international(StructureId::make('s'), new StructureCode('ADESS-BE'), new Label('ADESS Belgique'), new LanguageList(['fr', 'nl', 'de']), new \DateTimeImmutable());
    }
}
