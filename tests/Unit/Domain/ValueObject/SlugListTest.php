<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\ValueObject;

use App\Domain\Exception\InvalidValueException;
use App\Domain\ValueObject\Shared\Slug;
use App\Domain\ValueObject\Shared\SlugList;
use PHPUnit\Framework\TestCase;

final class SlugListTest extends TestCase
{
    public function testItKeepsDistinctSlugsInOrder(): void
    {
        $list = SlugList::fromString('first-aid, logistics,first-aid,');

        self::assertSame(['first-aid', 'logistics'], $list->values());
        self::assertTrue($list->contains(new Slug('logistics')));
        self::assertSame('first-aid,logistics', (string) $list);
        self::assertCount(0, SlugList::fromString(''));
    }

    public function testItRejectsInvalidSlugs(): void
    {
        $this->expectException(InvalidValueException::class);
        new SlugList(['Not a slug']);
    }
}
