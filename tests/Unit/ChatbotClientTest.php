<?php

namespace Tests\Unit;

use App\Exceptions\ChatbotException;
use App\Services\ChatbotClient;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ChatbotClientTest extends TestCase
{
    public function test_it_sends_the_private_service_contract_and_returns_the_response(): void
    {
        config([
            'services.chatbot.url' => 'http://private-chat.test/completions',
            'services.chatbot.key' => 'test-chatbot-key',
            'services.chatbot.timeout' => 7,
        ]);
        Http::fake([
            'http://private-chat.test/*' => Http::response(['response' => 'Answer'], 200),
        ]);

        $result = app(ChatbotClient::class)->complete('What is this?', [4, 9]);

        $this->assertSame('Answer', $result);
        Http::assertSent(function ($request) {
            return $request->url() === 'http://private-chat.test/completions'
                && $request->method() === 'POST'
                && $request->hasHeader('Authorization', 'Bearer test-chatbot-key')
                && $request->data() === [
                    'prompt' => 'What is this?',
                    'reference_ids' => [4, 9],
                ];
        });
    }

    public function test_it_rejects_an_invalid_private_service_response(): void
    {
        config([
            'services.chatbot.url' => 'http://private-chat.test/completions',
            'services.chatbot.key' => 'test-chatbot-key',
        ]);
        Http::fake([
            '*' => Http::response(['answer' => 'wrong field'], 200),
        ]);

        $this->expectException(ChatbotException::class);
        app(ChatbotClient::class)->complete('Question', []);
    }

    public function test_it_fails_when_the_private_service_is_not_configured(): void
    {
        config([
            'services.chatbot.url' => null,
            'services.chatbot.key' => null,
        ]);

        $this->expectException(ChatbotException::class);
        app(ChatbotClient::class)->complete('Question', []);
    }

    public function test_it_fails_when_the_private_service_key_is_not_configured(): void
    {
        config([
            'services.chatbot.url' => 'http://private-chat.test/completions',
            'services.chatbot.key' => null,
        ]);

        $this->expectException(ChatbotException::class);
        app(ChatbotClient::class)->complete('Question', []);
    }

    public function test_it_converts_private_service_http_failures_to_a_chatbot_exception(): void
    {
        config([
            'services.chatbot.url' => 'http://private-chat.test/completions',
            'services.chatbot.key' => 'test-chatbot-key',
        ]);
        Http::fake([
            '*' => Http::response(['message' => 'private failure'], 503),
        ]);

        $this->expectException(ChatbotException::class);
        app(ChatbotClient::class)->complete('Question', []);
    }
}