<?php

namespace Tests\Feature;

use App\Services\Recommendations\AcquiredProductIdsInterface;
use App\Services\Recommendations\EmbeddingClientInterface;
use App\Services\Recommendations\ProductRecommendationService;
use App\Services\Recommendations\VectorStoreInterface;
use Tests\TestCase;

class RecommendationContainerBindingsTest extends TestCase
{
    public function test_recommendation_service_dependencies_are_bound_in_the_application_container(): void
    {
        config([
            'services.openai.base_url' => 'https://openai.test/v1',
            'services.openai.key' => 'test-key',
            'services.openai.embedding_model' => 'test-embedding-model',
        ]);

        $this->assertInstanceOf(EmbeddingClientInterface::class, app(EmbeddingClientInterface::class));
        $this->assertInstanceOf(VectorStoreInterface::class, app(VectorStoreInterface::class));
        $this->assertInstanceOf(AcquiredProductIdsInterface::class, app(AcquiredProductIdsInterface::class));
        $this->assertInstanceOf(ProductRecommendationService::class, app(ProductRecommendationService::class));
    }
}