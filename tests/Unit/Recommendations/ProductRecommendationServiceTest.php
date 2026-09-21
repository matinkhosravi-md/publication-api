<?php

namespace Tests\Unit\Recommendations;

use App\Models\User;
use App\Services\Recommendations\AcquiredProductIdsInterface;
use App\Services\Recommendations\EmbeddingClientInterface;
use App\Services\Recommendations\ProductRecommendationService;
use App\Services\Recommendations\VectorStoreInterface;
use App\Services\Recommendations\WeightedVectorCalculator;
use PHPUnit\Framework\TestCase;

class ProductRecommendationServiceTest extends TestCase
{
    public function test_it_builds_a_weighted_favorite_vector_and_sorts_hits_by_reputation(): void
    {
        $embeddingClient = new FakeEmbeddingClient();
        $vectorStore = new FakeVectorStore();
        $acquired = new FakeAcquiredProductIds([10, 11]);
        $service = new ProductRecommendationService(
            $embeddingClient,
            $vectorStore,
            $acquired,
            new WeightedVectorCalculator()
        );
        $user = (new User())->forceFill(['id' => 7]);

        $ids = $service->candidateIds($user);

        $this->assertSame([31, 30], $ids);
        $this->assertSame([10, 11], $vectorStore->retrievedIds);
        $this->assertEquals([0.25, 0.75], $vectorStore->searchedVector);
        $this->assertSame([10, 11], $vectorStore->excludedIds);
    }
}

class FakeEmbeddingClient implements EmbeddingClientInterface
{
    public function embed(string $text): array
    {
        return ['vector' => [1.0], 'token_count' => 1];
    }

    public function dimensions(): int
    {
        return 2;
    }
}

class FakeAcquiredProductIds implements AcquiredProductIdsInterface
{
    /** @var array<int, int> */
    private $ids;

    public function __construct(array $ids)
    {
        $this->ids = $ids;
    }

    public function for(User $user): array
    {
        return $this->ids;
    }
}

class FakeVectorStore implements VectorStoreInterface
{
    /** @var array<int, int> */
    public $retrievedIds = [];

    /** @var array<int, float> */
    public $searchedVector = [];

    /** @var array<int, int> */
    public $excludedIds = [];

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
        $this->retrievedIds = $ids;
        return [
            ['id' => 10, 'vector' => [1, 0], 'payload' => ['token_count' => 1]],
            ['id' => 11, 'vector' => [0, 1], 'payload' => ['token_count' => 3]],
        ];
    }

    public function search(array $vector, array $excludedIds, EmbeddingClientInterface $embeddingClient): array
    {
        $this->searchedVector = $vector;
        $this->excludedIds = $excludedIds;
        return [
            ['id' => 30, 'score' => 0.99, 'payload' => ['product_id' => 30, 'reputation' => 4.5, 'rating_count' => 2]],
            ['id' => 31, 'score' => 0.98, 'payload' => ['product_id' => 31, 'reputation' => 4.8, 'rating_count' => 1]],
        ];
    }
}