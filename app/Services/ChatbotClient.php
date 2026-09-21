<?php

namespace App\Services;

use App\Exceptions\ChatbotException;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\ConnectionException;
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
}