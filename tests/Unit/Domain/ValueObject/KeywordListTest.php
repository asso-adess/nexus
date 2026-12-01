<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\ValueObject;

use App\Domain\Exception\InvalidValueException;
use App\Domain\ValueObject\Shared\KeywordList;
use PHPUnit\Framework\TestCase;

final class KeywordListTest extends TestCase
{
    public function testKeywordsAreNormalisedAndFoundAsWholeWords(): void
    {
        $keywords = KeywordList::fromString('Inondation, crue  séisme,crue');
        self::assertSame(['inondation', 'crue', 'séisme'], $keywords->values());
        self::assertSame('inondation,crue,séisme', (string) $keywords);
        self::assertSame(['crue'], $keywords->foundIn('Une CRUE soudaine, des écrues'));
    }

    public function testAKeywordIsASingleWord(): void
    {
        $this->expectException(InvalidValueException::class);
        new KeywordList(['a!']);
    }
}
