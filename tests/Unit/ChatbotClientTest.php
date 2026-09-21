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

    public function test_rag_branch_does_not_read_or_call_openai_configuration(): void
    {
        config([
            'services.chatbot.rag_activated' => true,
            'services.chatbot.url' => 'http://private-chat.test/completions',
            'services.chatbot.key' => 'test-chatbot-key',
            'services.openai.base_url' => 'http://invalid-openai.test',
            'services.openai.key' => null,
            'services.openai.model' => null,
        ]);
        Http::fake([
            'http://private-chat.test/*' => Http::response(['response' => 'RAG answer'], 200),
            'http://invalid-openai.test/*' => Http::response(['choices' => []], 500),
        ]);

        $this->assertSame('RAG answer', app(ChatbotClient::class)->complete('Question', [4, 9]));

        Http::assertSentCount(1);
        Http::assertSent(function ($request) {
            return $request->url() === 'http://private-chat.test/completions';
        });
    }

    public function test_non_rag_branch_does_not_read_or_call_rag_configuration(): void
    {
        config([
            'services.chatbot.rag_activated' => false,
            'services.chatbot.url' => 'http://invalid-rag.test/completions',
            'services.chatbot.key' => null,
            'services.openai.base_url' => 'http://openai-compatible.test/v1',
            'services.openai.key' => 'test-openai-key',
            'services.openai.model' => 'test-model',
        ]);
        Http::fake([
            'http://openai-compatible.test/*' => Http::response([
                'choices' => [
                    ['message' => ['content' => 'OpenAI answer']],
                ],
            ], 200),
            'http://invalid-rag.test/*' => Http::response(['response' => 'wrong branch'], 500),
        ]);

        $this->assertSame('OpenAI answer', app(ChatbotClient::class)->complete('Question', [4, 9]));

        Http::assertSentCount(1);
        Http::assertSent(function ($request) {
            return $request->url() === 'http://openai-compatible.test/v1/chat/completions'
                && $request->method() === 'POST'
                && $request->hasHeader('Authorization', 'Bearer test-openai-key')
                && $request->data() === [
                    'model' => 'test-model',
                    'messages' => [
                        ['role' => 'user', 'content' => 'Question'],
                    ],
                ];
        });
    }

    public function test_string_false_rag_flag_uses_the_openai_branch(): void
    {
        config([
            'services.chatbot.rag_activated' => 'false',
            'services.chatbot.url' => 'http://invalid-rag.test/completions',
            'services.chatbot.key' => null,
            'services.openai.base_url' => 'http://openai-compatible.test/v1',
            'services.openai.key' => 'test-openai-key',
            'services.openai.model' => 'test-model',
        ]);
        Http::fake([
            'http://openai-compatible.test/*' => Http::response([
                'choices' => [['message' => ['content' => 'OpenAI answer']]],
            ], 200),
        ]);

        $this->assertSame('OpenAI answer', app(ChatbotClient::class)->complete('Question', []));

        Http::assertSent(function ($request) {
            return $request->url() === 'http://openai-compatible.test/v1/chat/completions';
        });
    }

    public function test_malformed_openai_response_is_rejected_without_an_array_access_warning(): void
    {
        config([
            'services.chatbot.rag_activated' => false,
            'services.openai.base_url' => 'http://openai-compatible.test/v1',
            'services.openai.key' => 'test-openai-key',
            'services.openai.model' => 'test-model',
        ]);
        Http::fake([
            '*' => Http::response(['choices' => [['message' => null]]], 200),
        ]);

        $this->expectException(\App\Exceptions\ChatbotException::class);
        app(ChatbotClient::class)->complete('Question', []);
    }

    public function test_non_rag_branch_accepts_a_base_url_that_already_contains_chat_completions(): void
    {
        config([
            'services.chatbot.rag_activated' => false,
            'services.openai.base_url' => 'http://openai-compatible.test/v1/chat/completions',
            'services.openai.key' => 'test-openai-key',
            'services.openai.model' => 'test-model',
        ]);
        Http::fake([
            '*' => Http::response([
                'choices' => [['message' => ['content' => 'OpenAI answer']]],
            ], 200),
        ]);

        app(ChatbotClient::class)->complete('Question', []);

        Http::assertSent(function ($request) {
            return $request->url() === 'http://openai-compatible.test/v1/chat/completions';
        });
    }

    public function test_non_rag_branch_requires_only_openai_configuration(): void
    {
        config([
            'services.chatbot.rag_activated' => false,
            'services.chatbot.url' => null,
            'services.chatbot.key' => null,
            'services.openai.base_url' => 'http://openai-compatible.test/v1',
            'services.openai.key' => 'test-openai-key',
            'services.openai.model' => 'test-model',
        ]);
        Http::fake([
            '*' => Http::response([
                'choices' => [['message' => ['content' => 'OpenAI answer']]],
            ], 200),
        ]);

        $this->assertSame('OpenAI answer', app(ChatbotClient::class)->complete('Question', []));
    }
}