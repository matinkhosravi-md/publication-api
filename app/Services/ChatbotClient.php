<?php

namespace App\Services;

use App\Exceptions\ChatbotException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Throwable;

class ChatbotClient
{
    /**
     * Send a prompt and the server-resolved resource scope to the private
     * completion service.
     *
     * @param string $prompt
     * @param array $referenceIds
     * @return string
     * @throws ChatbotException
     */
    public function complete(string $prompt, array $referenceIds): string
    {
        if (!$this->ragActivated()) {
            return $this->completeWithoutRag($prompt);
        }

        return $this->completeWithRag($prompt, $referenceIds);
    }

    protected function ragActivated(): bool
    {
        $value = config('services.chatbot.rag_activated', true);

        if (is_bool($value)) {
            return $value;
        }

        if ($value === null) {
            return true;
        }

        if (is_string($value)) {
            $parsed = filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            return $parsed === null ? true : $parsed;
        }

        return (bool) $value;
    }

    /**
     * Call the private RAG service. This method intentionally does not read
     * any OpenAI configuration.
     */
    protected function completeWithRag(string $prompt, array $referenceIds): string
    {
        $url = trim((string) config('services.chatbot.url'));
        if ($url === '') {
            throw new ChatbotException('Chatbot service is not configured.');
        }
        $key = trim((string) config('services.chatbot.key'));
        if ($key === '') {
            throw new ChatbotException('Chatbot service is not configured.');
        }

        try {
            $response = Http::acceptJson()
                ->asJson()
                ->withToken($key)
                ->timeout(max(1, (int) config('services.chatbot.timeout', 30)))
                ->post($url, [
                    'prompt' => $prompt,
                    'reference_ids' => array_values($referenceIds),
                ]);

            if ($response->failed()) {
                throw new ChatbotException('Chatbot service returned an HTTP error.');
            }

            $payload = $response->json();
            if (!is_array($payload) || !array_key_exists('response', $payload) || !is_string($payload['response'])) {
                throw new ChatbotException('Chatbot service returned an invalid response.');
            }

            return $payload['response'];
        } catch (ChatbotException $exception) {
            throw $exception;
        } catch (ConnectionException $exception) {
            throw new ChatbotException('Chatbot service is unavailable.', 0, $exception);
        } catch (Throwable $exception) {
            // Do not expose connection details or the private URL to clients.
            throw new ChatbotException('Chatbot service is unavailable.', 0, $exception);
        }
    }

    /**
     * Call an OpenAI-compatible chat-completions service. This method
     * intentionally does not read any RAG configuration.
     */
    protected function completeWithoutRag(string $prompt): string
    {
        $baseUrl = trim((string) config('services.openai.base_url'));
        $key = trim((string) config('services.openai.key'));
        $model = trim((string) config('services.openai.model'));

        if ($baseUrl === '' || $key === '' || $model === '') {
            throw new ChatbotException('OpenAI-compatible chatbot service is not configured.');
        }

        try {
            $response = Http::acceptJson()
                ->asJson()
                ->withToken($key)
                ->timeout(30)
                ->post($this->chatCompletionsUrl($baseUrl), [
                    'model' => $model,
                    'messages' => [
                        [
                            'role' => 'user',
                            'content' => $prompt,
                        ],
                    ],
                ]);

            if ($response->failed()) {
                throw new ChatbotException('OpenAI-compatible chatbot service returned an HTTP error.');
            }

            $payload = $response->json();
            $content = null;
            if (is_array($payload)
                && isset($payload['choices'][0])
                && is_array($payload['choices'][0])
                && isset($payload['choices'][0]['message'])
                && is_array($payload['choices'][0]['message'])
                && isset($payload['choices'][0]['message']['content'])
                && is_string($payload['choices'][0]['message']['content'])) {
                $content = $payload['choices'][0]['message']['content'];
            }

            if (!is_string($content)) {
                throw new ChatbotException('OpenAI-compatible chatbot service returned an invalid response.');
            }

            return $content;
        } catch (ChatbotException $exception) {
            throw $exception;
        } catch (ConnectionException $exception) {
            throw new ChatbotException('OpenAI-compatible chatbot service is unavailable.', 0, $exception);
        } catch (Throwable $exception) {
            throw new ChatbotException('OpenAI-compatible chatbot service is unavailable.', 0, $exception);
        }
    }

    protected function chatCompletionsUrl(string $baseUrl): string
    {
        $baseUrl = rtrim($baseUrl, '/');
        if (substr($baseUrl, -strlen('/chat/completions')) === '/chat/completions') {
            return $baseUrl;
        }

        return $baseUrl . '/chat/completions';
    }
}