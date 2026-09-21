<?php

namespace Tests\Unit\Recommendations;

use App\Models\Product;
use App\Models\Rating;
use App\Models\Publisher;
use App\Services\Recommendations\EmbeddingClientInterface;
use App\Services\Recommendations\ProductEmbeddingTextBuilder;
use App\Services\Recommendations\ProductReputationCalculator;
use App\Services\Recommendations\ProductVectorizationService;
use App\Services\Recommendations\VectorStoreInterface;
use PHPUnit\Framework\TestCase;

class ProductVectorizationServiceTest extends TestCase
{
    public function test_point_contains_product_id_token_count_and_reputation_payload(): void
    {
        $product = new Product([
            'title' => 'A product',
            'description' => 'Useful content',
            'type' => 'video',
            'status' => 'enable',
        ]);
        $product->forceFill(['id' => 42]);
        $product->setRelation('publisher', new Publisher(['name' => 'Publisher']));
        $product->publisher->setRelation('fields', collect());
        $product->setRelation('categories', collect());
        $product->setRelation('tags', collect());
        $product->setRelation('creators', collect());
        $product->setRelation('courses', collect());
        $product->setRelation('ratings', collect([
            new Rating(['rate' => 4]),
            new Rating(['rate' => 5]),
        ]));

        $service = new ProductVectorizationService(
            new FixedEmbeddingClient(),
            new RecordingVectorStore(),
            new ProductEmbeddingTextBuilder(),
            new ProductReputationCalculator()
        );

        $point = $service->point($product);

        $this->assertSame(42, $point['id']);
        $this->assertSame([0.1, 0.2], $point['vector']);
        $this->assertSame(12, $point['payload']['token_count']);
        $this->assertSame(4.5, $point['payload']['reputation']);
        $this->assertSame(2, $point['payload']['rating_count']);
        $this->assertSame('enable', $point['payload']['status']);
    }
}

class FixedEmbeddingClient implements EmbeddingClientInterface
{
    public function embed(string $text): array
    {
        return ['vector' => [0.1, 0.2], 'token_count' => 12];
    }

    public function dimensions(): int
    {
        return 2;
    }
}

class RecordingVectorStore implements VectorStoreInterface
{
    public function ensureCollection(EmbeddingClientInterface $embeddingClient): void
    {
    }

    public function recreateCollection(EmbeddingClientInterface $embeddingClient): void
    {
    }

    public function upsert(array $points, EmbeddingClientInterface $embeddingClient): void
    {
    }

    public function retrieve(array $ids, EmbeddingClientInterface $embeddingClient): array
    {
        return [];
    }

    public function search(array $vector, array $excludedIds, EmbeddingClientInterface $embeddingClient): array
    {
        return [];
    }
}