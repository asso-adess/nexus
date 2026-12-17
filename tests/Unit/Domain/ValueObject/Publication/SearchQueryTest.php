<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\ValueObject\Publication;

use App\Domain\Exception\InvalidValueException;
use App\Domain\ValueObject\Publication\SearchQuery;
use App\Domain\ValueObject\Shared\Page;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;

final class SearchQueryTest extends TestCase
{
    public function testWordsAreSearchedWithoutAccentsNorCase(): void
    {
        $query = new SearchQuery("  Vague de FROID : les réflexes, l'œil ouvert  ");

        self::assertSame(['vague', 'de', 'froid', 'les', 'reflexes', 'oeil', 'ouvert'], $query->words(), 'Single letters are dropped.');
        self::assertSame("Vague de FROID : les réflexes, l'œil ouvert", $query->text());
        self::assertSame('premiers secours a l ecole', SearchQuery::normalize("Premiers-secours à l'École"));
    }

    #[TestWith([''])]
    #[TestWith(['a b c'])]
    #[TestWith(['un deux trois quatre cinq six sept huit neuf'])]
    #[TestWith(['xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx'])]
    public function testASearchHasOneToEightWords(string $text): void
    {
        $this->expectException(InvalidValueException::class);

        new SearchQuery($text);
    }

    public function testPagesSplitALongList(): void
    {
        $page = new Page(3, 10);

        self::assertSame(20, $page->offset());
        self::assertSame(3, $page->count(21));
        self::assertSame(1, $page->count(0), 'An empty list still has its first page.');
    }

    #[TestWith([0, 10])]
    #[TestWith([1, 0])]
    #[TestWith([1, 101])]
    public function testPagesHaveSensibleBounds(int $number, int $size): void
    {
        $this->expectException(InvalidValueException::class);

        new Page($number, $size);
    }
}
