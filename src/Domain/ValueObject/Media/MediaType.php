<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Media;

/**
 * Image formats the media library accepts (no SVG: it may carry scripts).
 */
enum MediaType: string
{
    case Jpeg = 'image/jpeg';
    case Png = 'image/png';
    case Webp = 'image/webp';
    case Gif = 'image/gif';

    public function extension(): string
    {
        return match ($this) {
            self::Jpeg => 'jpg',
            self::Png => 'png',
            self::Webp => 'webp',
            self::Gif => 'gif',
        };
    }
}
