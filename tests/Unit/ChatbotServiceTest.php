<?php

namespace Tests\Unit;

use App\Exceptions\ChatbotException;
use App\Models\ChatMessage;
use App\Models\User;
use App\Services\ChatbotClient;
use App\Services\ChatbotReferenceResolver;
use App\Services\ChatbotService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ChatbotServiceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config([
            'database.default' => 'chatbot_service_test',
            'database.connections.chatbot_service_test' => [
                'driver' => 'sqlite',
                'database' => ':memory:',
                'prefix' => '',
            ],
        ]);
        Schema::create('chat_messages', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->text('prompt');
            $table->text('response')->nullable();
            $table->json('reference_ids');
            $table->string('status');
            $table->text('error')->nullable();
            $table->timestamps();
        });
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('chat_messages');
        DB::purge('chatbot_service_test');
        parent::tearDown();
    }

    public function test_it_persists_a_successful_exchange(): void
    {
        $resolver = \Mockery::mock(ChatbotReferenceResolver::class);
        $resolver->shouldReceive('resolve')->once()->andReturn([1, 2]);
        $client = \Mockery::mock(ChatbotClient::class);
        $client->shouldReceive('complete')->once()->with('Question', [1, 2])->andReturn('Answer');

        $user = new User();
        $user->setAttribute('id', 10);
        $response = (new ChatbotService($client, $resolver))->chat($user, 'Question');

        $this->assertSame('Answer', $response);
        $this->assertDatabaseHas('chat_messages', [
            'user_id' => 10,
            'prompt' => 'Question',
            'response' => 'Answer',
            'status' => 'completed',
        ]);
        $this->assertSame([1, 2], ChatMessage::firstOrFail()->reference_ids);
    }

    public function test_it_persists_a_failed_exchange_without_private_error_details(): void
    {
        $resolver = \Mockery::mock(ChatbotReferenceResolver::class);
        $resolver->shouldReceive('resolve')->once()->andReturn([]);
        $client = \Mockery::mock(ChatbotClient::class);
        $client->shouldReceive('complete')->once()->andThrow(new ChatbotException('private URL must not be stored'));

        $user = new User();
        $user->setAttribute('id', 10);
        $this->expectException(ChatbotException::class);
        try {
            (new ChatbotService($client, $resolver))->chat($user, 'Question');
        } finally {
            $this->assertDatabaseHas('chat_messages', [
                'user_id' => 10,
                'prompt' => 'Question',
                'status' => 'failed',
                'error' => 'Chatbot service request failed.',
            ]);
        }
    }
}