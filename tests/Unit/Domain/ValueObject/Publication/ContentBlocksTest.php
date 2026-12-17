<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\ValueObject\Publication;

use App\Domain\Exception\InvalidValueException;
use App\Domain\ValueObject\Media\MediaId;
use App\Domain\ValueObject\Publication\ContentBlock;
use App\Domain\ValueObject\Publication\ContentBlocks;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class ContentBlocksTest extends TestCase
{
    private const string MEDIA = '01890a5d-ac96-7b8c-9d0e-1f2a3b4c5d6e';

    public function testPlainTextBecomesParagraphs(): void
    {
        $content = ContentBlocks::fromPlainText("  Premier paragraphe.\nMême paragraphe.\n\n\n  Second.  \r\n\r\n");

        self::assertCount(2, $content);
        self::assertSame([['type' => 'paragraph', 'text' => "Premier paragraphe.\nMême paragraphe."], ['type' => 'paragraph', 'text' => 'Second.']], $content->toArray());
    }

    public function testEveryBlockTypeSurvivesItsStoredForm(): void
    {
        $content = new ContentBlocks([
            ContentBlock::heading('Les gestes', 3),
            ContentBlock::paragraph('Alerter.'),
            ContentBlock::image(MediaId::make(self::MEDIA), 'Légende'),
            ContentBlock::quote('Ne rien faire est le seul risque.', 'Une formatrice'),
            ContentBlock::video('https://www.youtube.com/watch?v=abcdefghijk'),
        ]);

        $stored = ContentBlocks::fromString((string) $content);

        self::assertEquals($content, $stored);
        self::assertSame("Les gestes\n\nAlerter.\n\nLégende\n\nNe rien faire est le seul risque.", $stored->plainText());
        self::assertEquals([MediaId::make(self::MEDIA)], $stored->mediaIds());
    }

    public function testVideosAreEmbeddedWithoutTrackingCookies(): void
    {
        self::assertSame('https://www.youtube-nocookie.com/embed/abcdefghijk', ContentBlock::video('https://youtu.be/abcdefghijk')->embedUrl());
        self::assertSame('https://player.vimeo.com/video/123456789', ContentBlock::video('https://vimeo.com/123456789')->embedUrl());
        self::assertNull(ContentBlock::paragraph('Texte')->embedUrl());
    }

    /**
     * @return iterable<string, array{array<string, mixed>}>
     */
    public static function invalidBlocks(): iterable
    {
        yield 'unknown type' => [['type' => 'table']];
        yield 'empty paragraph' => [['type' => 'paragraph', 'text' => '   ']];
        yield 'heading level 1' => [['type' => 'heading', 'text' => 'Titre', 'level' => 1]];
        yield 'image without media' => [['type' => 'image']];
        yield 'video of another site' => [['type' => 'video', 'url' => 'https://example.com/video.mp4']];
        yield 'javascript video' => [['type' => 'video', 'url' => 'javascript:alert(1)']];
        yield 'too long quote' => [['type' => 'quote', 'text' => str_repeat('a', 1001)]];
    }

    /**
     * @param array<string, mixed> $block
     */
    #[DataProvider('invalidBlocks')]
    public function testInvalidBlocksAreRefused(array $block): void
    {
        $this->expectException(InvalidValueException::class);

        ContentBlocks::fromArray([$block]);
    }

    public function testAnArticleHasBetweenOneAndAHundredBlocks(): void
    {
        $this->expectException(InvalidValueException::class);

        ContentBlocks::fromPlainText(" \n\n ");
    }

    public function testMalformedStoredContentIsRefused(): void
    {
        $this->expectException(InvalidValueException::class);

        ContentBlocks::fromString('{"type": "paragraph"}');
    }
}
