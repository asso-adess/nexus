<?php

declare(strict_types=1);

namespace App\Tests\Support;

use App\Domain\Exception\Ai\LanguageModelUnavailableException;
use App\Domain\Port\Ai\LanguageModelInterface;
use App\Domain\ValueObject\Ai\Completion;
use App\Domain\ValueObject\Ai\Prompt;

/**
 * Test double of the language model: disabled by default, like the platform. When enabled, it
 * "summarises" with the first sentence of the text and costs one unit per 4 characters.
 */
final class FakeLanguageModel implements LanguageModelInterface
{
    private static bool $available = false;

    /** Texts received, to prove what was (or was not) sent to the provider. */
    private static int $received = 0;

    public static function enable(bool $available = true): void
    {
        self::$available = $available;
        self::$received = 0;
    }

    public static function received(): int
    {
        return self::$received;
    }

    public function isEnabled(): bool
    {
        return self::$available;
    }

    public function complete(Prompt $prompt): Completion
    {
        if (!self::$available) {
            throw LanguageModelUnavailableException::disabled();
        }
        ++self::$received;
        $lines = preg_split('/\R+/u', trim($prompt->text)) ?: [];
        $body = trim(implode(' ', \array_slice($lines, 1))) ?: trim($prompt->text);
        $first = preg_split('/(?<=[.!?])\s/u', $body)[0] ?? $body;

        return new Completion('Résumé : '.trim((string) $first), 'fake', (int) ceil(mb_strlen($prompt->text) / 4));
    }
}
