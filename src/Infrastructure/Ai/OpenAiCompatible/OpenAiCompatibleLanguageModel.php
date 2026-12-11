<?php

declare(strict_types=1);

namespace App\Infrastructure\Ai\OpenAiCompatible;

use App\Domain\Exception\Ai\LanguageModelUnavailableException;
use App\Domain\Port\Ai\LanguageModelInterface;
use App\Domain\ValueObject\Ai\Completion;
use App\Domain\ValueObject\Ai\Prompt;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Contracts\HttpClient\Exception\ExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

/**
 * Any provider speaking the "chat completions" protocol: hosted (Mistral, OpenAI...) or
 * self-hosted (Ollama, vLLM...), chosen with AI_BASE_URL and AI_MODEL.
 */
final readonly class OpenAiCompatibleLanguageModel implements LanguageModelInterface
{
    public function __construct(
        private HttpClientInterface $httpClient,
        #[Autowire(env: 'AI_BASE_URL')]
        private string $baseUrl,
        #[Autowire(env: 'AI_MODEL')]
        private string $model,
        #[Autowire(env: 'AI_API_KEY')]
        private string $apiKey,
    ) {}

    public function isEnabled(): bool
    {
        return '' !== $this->baseUrl && '' !== $this->model;
    }

    public function complete(Prompt $prompt): Completion
    {
        if (!$this->isEnabled()) {
            throw LanguageModelUnavailableException::disabled();
        }
        try {
            $response = $this->httpClient->request('POST', rtrim($this->baseUrl, '/').'/chat/completions', [
                'auth_bearer' => '' === $this->apiKey ? null : $this->apiKey,
                'timeout' => 30,
                'json' => [
                    'model' => $this->model,
                    'max_tokens' => $prompt->maxUnits,
                    'messages' => [
                        ['role' => 'system', 'content' => $prompt->instruction],
                        ['role' => 'user', 'content' => $prompt->text],
                    ],
                ],
            ]);
            $body = $response->toArray();
        } catch (ExceptionInterface) {
            throw LanguageModelUnavailableException::failed();
        }
        $choices = $body['choices'] ?? null;
        $message = \is_array($choices) && \is_array($choices[0] ?? null) && \is_array($choices[0]['message'] ?? null) ? $choices[0]['message'] : [];
        $text = \is_string($message['content'] ?? null) ? trim($message['content']) : '';
        if ('' === $text) {
            throw LanguageModelUnavailableException::failed();
        }
        $usage = \is_array($body['usage'] ?? null) ? $body['usage'] : [];
        $units = \is_int($usage['total_tokens'] ?? null) ? $usage['total_tokens'] : (int) ceil((mb_strlen($prompt->text) + mb_strlen($text)) / 4);

        return new Completion($text, 'openai-compatible:'.$this->model, $units);
    }
}
