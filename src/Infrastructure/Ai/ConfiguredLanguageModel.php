<?php

declare(strict_types=1);

namespace App\Infrastructure\Ai;

use App\Domain\Port\Ai\LanguageModelInterface;
use App\Domain\ValueObject\Ai\Completion;
use App\Domain\ValueObject\Ai\Prompt;
use App\Infrastructure\Ai\Disabled\DisabledLanguageModel;
use App\Infrastructure\Ai\OpenAiCompatible\OpenAiCompatibleLanguageModel;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

/**
 * The provider chosen by AI_PROVIDER: "disabled" (the default, also used for an unknown value)
 * or "openai_compatible".
 */
final readonly class ConfiguredLanguageModel implements LanguageModelInterface
{
    public function __construct(
        private DisabledLanguageModel $disabled,
        private OpenAiCompatibleLanguageModel $openAiCompatible,
        #[Autowire(env: 'AI_PROVIDER')]
        private string $provider,
    ) {}

    public function complete(Prompt $prompt): Completion
    {
        return match ($this->provider) {
            'openai_compatible' => $this->openAiCompatible->complete($prompt),
            default => $this->disabled->complete($prompt),
        };
    }
}
