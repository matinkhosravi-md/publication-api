<?php

namespace Tests\Feature;

use App\Services\Recommendations\EmbeddingClientInterface;
use App\Services\Recommendations\QdrantClient;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use Tests\TestCase;

class RecommendationProviderClientsTest extends TestCase
{
    public function test_openai_client_returns_embedding_and_prompt_token_count(): void
    {
        config([
            'services.openai.base_url' => 'https://openai.test/v1',
            'services.openai.key' => 'test-key',
            'services.openai.embedding_model' => 'test-embedding-model',
        ]);
        $handler = HandlerStack::create(new MockHandler([
            new Response(200, [], json_encode([
                'data' => [['embedding' => [1, 2, 3]]],
                'usage' => ['prompt_tokens' => 17],
            ])),
        ]));

        $client = new \App\Services\Recommendations\OpenAIEmbeddingClient(
            new Client(['handler' => $handler, 'base_uri' => 'https://openai.test/v1/'])
        );

        $this->assertSame([
            'vector' => [1.0, 2.0, 3.0],
            'token_count' => 17,
        ], $client->embed('test text'));
    }

    public function test_qdrant_creates_a_missing_collection_using_model_dimensions(): void
    {
        config([
            'services.qdrant.url' => 'http://qdrant.test',
            'services.qdrant.collection' => 'products',
            'services.qdrant.api_key' => null,
        ]);
        $handler = HandlerStack::create(new MockHandler([
            new Response(404, [], json_encode(['status' => ['error' => 'Not found']])),
            new Response(200, [], json_encode(['result' => true, 'status' => 'ok'])),
        ]));
        $client = new QdrantClient(new Client([
            'handler' => $handler,
            'base_uri' => 'http://qdrant.test/',
        ]));
        $embeddingClient = new FakeProviderEmbeddingClient();

        $client->ensureCollection($embeddingClient);

        $this->assertSame(1, $embeddingClient->dimensionCalls);
    }
}

class FakeProviderEmbeddingClient implements EmbeddingClientInterface
{
    public $dimensionCalls = 0;

    public function embed(string $text): array
    {
        return ['vector' => [1, 2, 3], 'token_count' => 1];
    }

    public function dimensions(): int
    {
        $this->dimensionCalls++;
        return 3;
    }
}