<?php

declare(strict_types=1);

namespace App\Domain\Port\Ai;

use App\Domain\Exception\Ai\LanguageModelUnavailableException;
use App\Domain\ValueObject\Ai\Completion;
use App\Domain\ValueObject\Ai\Prompt;

/**
 * A language model, whatever its provider (ADR 0022). Its answers are proposals that a human
 * validates; the platform works without it.
 */
interface LanguageModelInterface
{
    /**
     * @throws LanguageModelUnavailableException when AI is disabled or the provider fails
     */
    public function complete(Prompt $prompt): Completion;
}
