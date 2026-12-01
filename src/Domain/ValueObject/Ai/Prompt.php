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
}
