<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Entity;

use App\Domain\Entity\Media;
use App\Domain\Exception\Media\InvalidMediaException;
use App\Domain\ValueObject\Media\ImageFacts;
use App\Domain\ValueObject\Media\MediaType;
use PHPUnit\Framework\TestCase;

final class MediaTest extends TestCase
{
    public function testAcceptsTheUsualImageFormats(): void
    {
        self::assertSame(MediaType::Png, Media::accept(2048, new ImageFacts('image/png', 1200, 630)));
        self::assertSame('jpg', Media::accept(Media::MAX_BYTES, new ImageFacts('image/jpeg', 10, 10))->extension());
    }

    public function testRefusesWhatIsNotAnImage(): void
    {
        $this->expectExceptionObject(InvalidMediaException::notAnImage());

        Media::accept(100, null);
    }

    public function testRefusesSvgImages(): void
    {
        $this->expectExceptionObject(InvalidMediaException::notAnImage());

        Media::accept(100, new ImageFacts('image/svg+xml', 10, 10));
    }

    public function testRefusesFilesOverFiveMegabytes(): void
    {
        $this->expectExceptionObject(InvalidMediaException::tooLarge(Media::MAX_BYTES));

        Media::accept(Media::MAX_BYTES + 1, new ImageFacts('image/png', 10, 10));
    }
}
