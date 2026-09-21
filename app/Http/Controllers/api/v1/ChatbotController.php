<?php

namespace App\Http\Controllers\api\v1;

use App\Exceptions\ChatbotException;
use App\Http\Controllers\Controller;
use App\Http\Requests\ChatbotRequest;
use App\Services\ChatbotService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class ChatbotController extends Controller
{
    protected $chatbotService;

    public function __construct(ChatbotService $chatbotService)
    {
        $this->chatbotService = $chatbotService;
    }

    public function chat(ChatbotRequest $request): JsonResponse
    {
        try {
            $response = $this->chatbotService->chat($request->user(), $request->input('prompt'));

            return success('Chat response successfully', ['response' => $response]);
        } catch (ChatbotException $exception) {
            Log::warning('Private chatbot service request failed.', [
                'user_id' => optional($request->user())->getKey(),
            ]);

            return failed('Chatbot service is unavailable.', 502);
        }
    }
}