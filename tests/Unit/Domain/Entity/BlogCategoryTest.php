<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Entity;

use App\Domain\Entity\BlogCategory;
use App\Domain\Entity\Structure;
use App\Domain\Exception\Blog\InvalidBlogCategoryException;
use App\Domain\ValueObject\Blog\BlogCategoryId;
use App\Domain\ValueObject\Shared\Label;
use App\Domain\ValueObject\Shared\LanguageCode;
use App\Domain\ValueObject\Shared\LanguageList;
use App\Domain\ValueObject\Shared\LocalizedLabels;
use App\Domain\ValueObject\Shared\Slug;
use App\Domain\ValueObject\Structure\StructureCode;
use App\Domain\ValueObject\Structure\StructureId;
use PHPUnit\Framework\TestCase;

final class BlogCategoryTest extends TestCase
{
    public function testACategoryIsNamedInTheLanguagesOfItsStructure(): void
    {
        $category = BlogCategory::create(BlogCategoryId::make('c'), self::belgium(), new Slug('prevention'), new LocalizedLabels(['fr' => 'Prévention', 'nl' => 'Preventie']), new \DateTimeImmutable());

        self::assertTrue($category->belongsTo(StructureId::make('be')));
        self::assertFalse($category->belongsTo(StructureId::make('fr')));
        self::assertSame('Preventie', $category->nameIn(new LanguageCode('nl')));
    }

    public function testANameInALanguageTheStructureDoesNotPublishInIsRefused(): void
    {
        $this->expectException(InvalidBlogCategoryException::class);
        BlogCategory::create(BlogCategoryId::make('c'), self::belgium(), new Slug('prevention'), new LocalizedLabels(['en' => 'Prevention']), new \DateTimeImmutable());
    }

    private static function belgium(): Structure
    {
        return Structure::international(StructureId::make('be'), new StructureCode('ADESS-BE'), new Label('ADESS Belgique'), new LanguageList(['fr', 'nl']), new \DateTimeImmutable());
    }
}
