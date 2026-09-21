<?php

namespace App\Services\Recommendations;

use GuzzleHttp\Client;
use GuzzleHttp\ClientInterface;
use GuzzleHttp\Exception\GuzzleException;

class OpenAIEmbeddingClient implements EmbeddingClientInterface
{
    /** @var ClientInterface */
    private $client;

    /** @var string */
    private $apiKey;

    /** @var string */
    private $model;

    /** @var ProductEmbeddingTextBuilder */
    private $textBuilder;

    /**
     * @param ClientInterface|null $client
     * @param ProductEmbeddingTextBuilder|null $textBuilder
     */
    public function __construct(ClientInterface $client = null, ProductEmbeddingTextBuilder $textBuilder = null)
    {
        $baseUrl = trim((string) config('services.openai.base_url'));
        $this->apiKey = trim((string) config('services.openai.key'));
        $this->model = trim((string) config('services.openai.embedding_model'));
        $this->textBuilder = $textBuilder ?: new ProductEmbeddingTextBuilder();

        if ($baseUrl === '' || $this->apiKey === '' || $this->model === '') {
            throw new RecommendationServiceException(
                'OPENAI_BASEURL, OPENAI_KEY, and OPENAI_EMBEDDING_MODEL must be configured.'
            );
        }

        $this->client = $client ?: new Client([
            'base_uri' => rtrim($baseUrl, '/') . '/',
            'timeout' => (float) config('services.openai.timeout', 30),
        ]);
    }

    /**
     * @param string $text
     * @return array{vector: array, token_count: int}
     */
    public function embed(string $text): array
    {
        $text = trim($text);
        if ($text === '') {
            throw new RecommendationServiceException('Cannot create an embedding for empty text.');
        }

        try {
            $response = $this->client->request('POST', 'embeddings', [
                'headers' => $this->headers(),
                'json' => [
                    'model' => $this->model,
                    'input' => $text,
                ],
            ]);
        } catch (GuzzleException $exception) {
            throw new RecommendationServiceException(
                'The OpenAI embedding request failed: ' . $exception->getMessage(),
                0,
                $exception
            );
        }

        $payload = json_decode((string) $response->getBody(), true);
        if (!is_array($payload)) {
            throw new RecommendationServiceException('The OpenAI embedding response was not valid JSON.');
        }
        $vector = $payload['data'][0]['embedding'] ?? null;
        if (!is_array($vector) || count($vector) === 0) {
            throw new RecommendationServiceException('The OpenAI embedding response did not contain a vector.');
        }

        $tokenCount = $payload['usage']['prompt_tokens'] ?? null;
        if (!is_numeric($tokenCount) || (int) $tokenCount < 1) {
            $tokenCount = $this->textBuilder->estimateTokenCount($text);
        }

        return [
            'vector' => array_map('floatval', array_values($vector)),
            'token_count' => (int) $tokenCount,
        ];
    }

    public function dimensions(): int
    {
        return count($this->embed('Embedding dimension probe.')['vector']);
    }

    /**
     * @return array<string, string>
     */
    private function headers(): array
    {
        return [
            'Accept' => 'application/json',
            'Authorization' => 'Bearer ' . $this->apiKey,
            'Content-Type' => 'application/json',
        ];
    }
}