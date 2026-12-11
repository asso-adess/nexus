<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Ai;

use App\Domain\Exception\InvalidValueException;

/**
 * What is asked to a language model: an instruction and the text it applies to.
 */
final readonly class Prompt
{
    /**
     * @throws InvalidValueException
     */
    public function __construct(
        public string $instruction,
        public string $text,
        public int $maxUnits = 400,
    ) {
        if ('' === trim($instruction) || '' === trim($text) || $maxUnits < 1) {
            throw new InvalidValueException('A prompt needs an instruction, a text and a positive budget.');
        }
    }

    /**
     * What sending the instruction and the text costs, estimated before sending: one unit per
     * four characters, rounded up (the usual order of magnitude of a token).
     */
    public static function estimateInputUnits(string $instruction, string $text): int
    {
        return (int) ceil((mb_strlen($instruction) + mb_strlen($text)) / 4);
    }
}
