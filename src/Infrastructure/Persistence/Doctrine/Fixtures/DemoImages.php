<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Fixtures;

/**
 * Illustrations of the demo articles, drawn as PNG without any image extension: a vertical
 * gradient between two colours with a large disc and a band, in the colours of each theme.
 * Placeholders until the pictures of the mock-ups are imported.
 */
final class DemoImages
{
    /**
     * @param array{int, int, int} $top    colour at the top (RGB)
     * @param array{int, int, int} $bottom colour at the bottom
     * @param array{int, int, int} $accent colour of the disc and the band
     */
    public static function png(int $width, int $height, array $top, array $bottom, array $accent): string
    {
        $radius = intdiv(min($width, $height), 3);
        [$cx, $cy] = [intdiv($width * 2, 3), intdiv($height * 2, 5)];
        $band = [intdiv($height * 3, 4), intdiv($height * 3, 4) + max(1, intdiv($height, 14))];
        $accentPixel = pack('C3', ...$accent);
        $raw = '';
        for ($y = 0; $y < $height; ++$y) {
            $ratio = $height > 1 ? $y / ($height - 1) : 0.0;
            $pixel = pack('C3', ...array_map(static fn (int $from, int $to): int => (int) round($from + ($to - $from) * $ratio), $top, $bottom));
            if ($y >= $band[0] && $y < $band[1]) {
                $raw .= "\0".str_repeat($accentPixel, $width);
                continue;
            }
            $dy = $y - $cy;
            $half = $dy * $dy <= $radius * $radius ? (int) sqrt($radius * $radius - $dy * $dy) : -1;
            if ($half < 0) {
                $raw .= "\0".str_repeat($pixel, $width);
                continue;
            }
            $from = max(0, $cx - $half);
            $to = min($width, $cx + $half);
            $raw .= "\0".str_repeat($pixel, $from).str_repeat($accentPixel, $to - $from).str_repeat($pixel, $width - $to);
        }

        return "\x89PNG\r\n\x1a\n"
            .self::chunk('IHDR', pack('NNCCCCC', $width, $height, 8, 2, 0, 0, 0))
            .self::chunk('IDAT', (string) gzcompress($raw, 9))
            .self::chunk('IEND', '');
    }

    private static function chunk(string $type, string $data): string
    {
        return pack('N', \strlen($data)).$type.$data.pack('N', crc32($type.$data));
    }
}
