<?php

namespace App\Services\Recommendations;

use GuzzleHttp\Client;
use GuzzleHttp\ClientInterface;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Exception\RequestException;

class QdrantClient implements VectorStoreInterface
{
    /** @var ClientInterface */
    private $client;

    /** @var string */
    private $collection;

    /** @var string|null */
    private $apiKey;

    /**
     * @param ClientInterface|null $client
     */
    public function __construct(ClientInterface $client = null)
    {
        $url = trim((string) config('services.qdrant.url'));
        $this->collection = trim((string) config('services.qdrant.collection'));
        $this->apiKey = config('services.qdrant.api_key') ?: null;

        if ($url === '' || $this->collection === '') {
            throw new RecommendationServiceException(
                'QDRANT_URL and QDRANT_COLLECTION must be configured.'
            );
        }

        $this->client = $client ?: new Client([
            'base_uri' => rtrim($url, '/') . '/',
            'timeout' => (float) config('services.qdrant.timeout', 30),
        ]);
    }

    public function ensureCollection(EmbeddingClientInterface $embeddingClient): void
    {
        $info = $this->collectionInfo();
        if ($info === null) {
            $dimensions = $embeddingClient->dimensions();
            if ($dimensions < 1) {
                throw new RecommendationServiceException('The embedding model returned an invalid vector dimension.');
            }

            try {
                $this->request('PUT', $this->collectionPath(), [
                    'json' => [
                        'vectors' => [
                            'size' => $dimensions,
                            'distance' => 'Cosine',
                        ],
                    ],
                ]);
            } catch (RecommendationServiceException $exception) {
                // Another worker may have created the collection between the
                // existence check and the create request.
                if ($exception->getCode() === 409 && $this->collectionInfo() !== null) {
                    return;
                }
                throw $exception;
            }
            return;
        }

    }

    /**
     * Recreate only when explicitly requested by the revectorization command.
     */
    public function recreateCollection(EmbeddingClientInterface $embeddingClient): void
    {
        $this->collectionInfo();
        try {
            $this->request('DELETE', $this->collectionPath(), [
                'query' => ['wait' => 'true'],
            ]);
        } catch (RecommendationServiceException $exception) {
            if ($exception->getCode() !== 404) {
                throw $exception;
            }
        }
        $this->ensureCollection($embeddingClient);
    }

    /**
     * @param array<int, array{id: int, vector: array, payload: array}> $points
     */
    public function upsert(array $points, EmbeddingClientInterface $embeddingClient): void
    {
        $this->ensureCollection($embeddingClient);
        if (!$points) {
            return;
        }

        $this->request('PUT', $this->collectionPath() . '/points', [
            'query' => ['wait' => 'true'],
            'json' => ['points' => array_values($points)],
        ]);
    }

    /**
     * @param array<int, int|string> $ids
     * @return array<int, array>
     */
    public function retrieve(array $ids, EmbeddingClientInterface $embeddingClient): array
    {
        $this->ensureCollection($embeddingClient);
        if (!$ids) {
            return [];
        }

        $payload = $this->request('POST', $this->collectionPath() . '/points', [
            'json' => [
                'ids' => array_values($ids),
                'with_payload' => true,
                'with_vector' => true,
            ],
        ]);

        return is_array($payload['result'] ?? null) ? $payload['result'] : [];
    }

    /**
     * @param array<int, float> $vector
     * @param array<int, int> $excludedIds
     * @return array<int, array>
     */
    public function search(array $vector, array $excludedIds, EmbeddingClientInterface $embeddingClient): array
    {
        $this->ensureCollection($embeddingClient);
        $mustNot = $excludedIds ? [['has_id' => array_values($excludedIds)]] : [];

        $payload = $this->request('POST', $this->collectionPath() . '/points/search', [
            'json' => [
                'vector' => array_values($vector),
                'limit' => max(1, (int) config('recommendations.qdrant.search_limit', 100)),
                'with_payload' => true,
                'filter' => array_filter([
                    'must' => [[
                        'key' => 'status',
                        'match' => ['value' => 'enable'],
                    ]],
                    'must_not' => $mustNot,
                ]),
            ],
        ]);

        return is_array($payload['result'] ?? null) ? $payload['result'] : [];
    }

    /**
     * @return array|null
     */
    private function collectionInfo(): ?array
    {
        try {
            $payload = $this->request('GET', $this->collectionPath());
            return is_array($payload['result'] ?? null) ? $payload['result'] : [];
        } catch (RecommendationServiceException $exception) {
            if ($exception->getCode() === 404) {
                return null;
            }
            throw $exception;
        }
    }

    private function collectionPath(): string
    {
        return 'collections/' . rawurlencode($this->collection);
    }

    /**
     * @param string $method
     * @param string $uri
     * @param array $options
     * @return array
     */
    private function request(string $method, string $uri, array $options = []): array
    {
        $options['headers'] = array_merge($this->headers(), $options['headers'] ?? []);
        try {
            $response = $this->client->request($method, $uri, $options);
        } catch (RequestException $exception) {
            $status = $exception->getResponse() ? $exception->getResponse()->getStatusCode() : 0;
            throw new RecommendationServiceException(
                'The Qdrant request failed: ' . $exception->getMessage(),
                $status,
                $exception
            );
        } catch (GuzzleException $exception) {
            throw new RecommendationServiceException(
                'The Qdrant request failed: ' . $exception->getMessage(),
                0,
                $exception
            );
        }

        $payload = json_decode((string) $response->getBody(), true);
        if (!is_array($payload)) {
            throw new RecommendationServiceException('Qdrant returned an invalid JSON response.');
        }
        if (is_array($payload['status'] ?? null) && isset($payload['status']['error'])) {
            throw new RecommendationServiceException('Qdrant returned an error: ' . $payload['status']['error']);
        }

        return $payload;
    }

    /**
     * @return array<string, string>
     */
    private function headers(): array
    {
        $headers = [
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ];
        if ($this->apiKey) {
            $headers['api-key'] = $this->apiKey;
        }
        return $headers;
    }
}