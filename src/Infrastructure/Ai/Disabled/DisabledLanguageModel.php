<?php

declare(strict_types=1);

namespace App\Infrastructure\Ai\Disabled;

use App\Domain\Exception\Ai\LanguageModelUnavailableException;
use App\Domain\Port\Ai\LanguageModelInterface;
use App\Domain\ValueObject\Ai\Completion;
use App\Domain\ValueObject\Ai\Prompt;

/**
 * The default provider: no AI. Every request is refused with an explicit 422.
 */
final readonly class DisabledLanguageModel implements LanguageModelInterface
{
    public function isEnabled(): bool
    {
        return false;
    }

    public function complete(Prompt $prompt): Completion
    {
        throw LanguageModelUnavailableException::disabled();
    }
}
