<?php

namespace App\Services\Recommendations;

interface EmbeddingClientInterface
{
    /**
     * @param string $text
     * @return array{vector: array, token_count: int}
     */
    public function embed(string $text): array;

    /**
     * Return the vector dimensions configured by the embedding model.
     *
     * @return int
     */
    public function dimensions(): int;
}