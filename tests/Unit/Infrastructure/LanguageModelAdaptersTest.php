<?php

declare(strict_types=1);

namespace App\Tests\Unit\Infrastructure;

use App\Domain\Exception\Ai\LanguageModelUnavailableException;
use App\Domain\ValueObject\Ai\Prompt;
use App\Infrastructure\Ai\ConfiguredLanguageModel;
use App\Infrastructure\Ai\Disabled\DisabledLanguageModel;
use App\Infrastructure\Ai\OpenAiCompatible\OpenAiCompatibleLanguageModel;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\JsonMockResponse;
use Symfony\Component\HttpClient\Response\MockResponse;

final class LanguageModelAdaptersTest extends TestCase
{
    public function testAiIsDisabledByDefault(): void
    {
        $model = new ConfiguredLanguageModel(new DisabledLanguageModel(), new OpenAiCompatibleLanguageModel(new MockHttpClient(), 'http://ai.test/v1', 'm', ''), 'disabled');

        $this->expectException(LanguageModelUnavailableException::class);
        $model->complete(new Prompt('Summarise.', 'Text.'));
    }

    public function testAnOpenAiCompatibleProviderIsCalled(): void
    {
        $client = new MockHttpClient(static function (string $method, string $url, array $options): JsonMockResponse {
            self::assertSame('POST', $method);
            self::assertSame('http://ai.test/v1/chat/completions', $url);
            self::assertIsString($options['body']);
            self::assertStringContainsString('"model":"small"', $options['body']);

            return new JsonMockResponse(['choices' => [['message' => ['content' => ' Un résumé. ']]], 'usage' => ['total_tokens' => 42]]);
        });
        $model = new ConfiguredLanguageModel(new DisabledLanguageModel(), new OpenAiCompatibleLanguageModel($client, 'http://ai.test/v1/', 'small', 'key'), 'openai_compatible');

        $completion = $model->complete(new Prompt('Summarise.', 'Text.'));
        self::assertSame('Un résumé.', $completion->text);
        self::assertSame('openai-compatible:small', $completion->provider);
        self::assertSame(42, $completion->units);
    }

    public function testAFailingProviderIsReportedAsUnavailable(): void
    {
        $model = new OpenAiCompatibleLanguageModel(new MockHttpClient(new MockResponse('', ['http_code' => 500])), 'http://ai.test/v1', 'small', '');

        $this->expectException(LanguageModelUnavailableException::class);
        $model->complete(new Prompt('Summarise.', 'Text.'));
    }
}
