<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\ValueObject\Shared;

use App\Domain\Exception\InvalidValueException;
use App\Domain\ValueObject\Shared\Slug;
use PHPUnit\Framework\TestCase;

final class SlugTest extends TestCase
{
    public function testATitleBecomesAReadableAddress(): void
    {
        self::assertSame('collecte-d-hiver-nous-avons-besoin-de-vous', Slug::fromText('Collecte d\'hiver : nous avons besoin de vous !')->value());
        self::assertSame('premiers-secours-a-l-ecole', Slug::fromText('Premiers secours à l\'école')->value());
        self::assertSame('kledinginzameling-in-brussel', Slug::fromText('Kledinginzameling in Brussel')->value());
        self::assertSame('item', Slug::fromText('!!')->value());
    }

    public function testALongTitleIsCutWithoutATrailingDash(): void
    {
        $slug = Slug::fromText(str_repeat('abcdefghi ', 10))->value();

        self::assertLessThanOrEqual(60, \strlen($slug));
        self::assertStringEndsNotWith('-', $slug);
    }

    public function testASuffixKeepsTheSlugWithinItsLength(): void
    {
        self::assertSame('news-2', new Slug('news')->withSuffix(2)->value());
        self::assertSame(60, \strlen(new Slug(str_repeat('a', 60))->withSuffix(12)->value()));
    }

    public function testAMalformedSlugIsRefused(): void
    {
        $this->expectException(InvalidValueException::class);
        new Slug('Not a slug');
    }
}
