<?php

namespace App\Services;

use App\Models\ChatMessage;
use App\Exceptions\ChatbotException;
use App\Models\User;
use Throwable;

class ChatbotService
{
    protected $client;
    protected $referenceResolver;

    public function __construct(ChatbotClient $client, ChatbotReferenceResolver $referenceResolver)
    {
        $this->client = $client;
        $this->referenceResolver = $referenceResolver;
    }

    /**
     * Log the exchange before calling the private service so failed attempts
     * are also retained in the chat history.
     *
     * @param User $user
     * @param string $prompt
     * @return string
     * @throws Throwable
     */
    public function chat(User $user, string $prompt): string
    {
        $referenceIds = $this->referenceResolver->resolve($user);
        // A completion must never be considered successful when its audit
        // record cannot be created.
        $message = ChatMessage::create([
            'user_id' => $user->getKey(),
            'prompt' => $prompt,
            'reference_ids' => $referenceIds,
            'status' => 'pending',
        ]);

        try {
            $response = $this->client->complete($prompt, $referenceIds);
            $message->update([
                'response' => $response,
                'status' => 'completed',
                'error' => null,
            ]);

            return $response;
        } catch (Throwable $exception) {
            try {
                $message->update([
                    'status' => 'failed',
                    'error' => 'Chatbot service request failed.',
                ]);
            } catch (Throwable $loggingException) {
                throw new ChatbotException('Chatbot service request failed.', 0, $exception);
            }

            throw $exception;
        }
    }
}