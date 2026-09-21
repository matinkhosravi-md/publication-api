<?php

namespace App\Services\Recommendations;

interface VectorStoreInterface
{
    public function ensureCollection(EmbeddingClientInterface $embeddingClient): void;

    public function recreateCollection(EmbeddingClientInterface $embeddingClient): void;

    /**
     * @param array<int, array{id: int, vector: array, payload: array}> $points
     */
    public function upsert(array $points, EmbeddingClientInterface $embeddingClient): void;

    /**
     * @param array<int, int|string> $ids
     * @return array<int, array>
     */
    public function retrieve(array $ids, EmbeddingClientInterface $embeddingClient): array;

    /**
     * @param array<int, float> $vector
     * @param array<int, int> $excludedIds
     * @return array<int, array>
     */
    public function search(array $vector, array $excludedIds, EmbeddingClientInterface $embeddingClient): array;
}