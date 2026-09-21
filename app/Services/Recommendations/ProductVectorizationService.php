<?php

namespace App\Services\Recommendations;

use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;

class ProductVectorizationService
{
    /** @var EmbeddingClientInterface */
    private $embeddingClient;

    /** @var VectorStoreInterface */
    private $qdrantClient;

    /** @var ProductEmbeddingTextBuilder */
    private $textBuilder;

    /** @var ProductReputationCalculator */
    private $reputationCalculator;

    public function __construct(
        EmbeddingClientInterface $embeddingClient,
        VectorStoreInterface $qdrantClient,
        ProductEmbeddingTextBuilder $textBuilder,
        ProductReputationCalculator $reputationCalculator
    ) {
        $this->embeddingClient = $embeddingClient;
        $this->qdrantClient = $qdrantClient;
        $this->textBuilder = $textBuilder;
        $this->reputationCalculator = $reputationCalculator;
    }

    public function query(): Builder
    {
        return Product::query()->with([
            'publisher.fields',
            'categories',
            'tags',
            'creators',
            'courses.episodes',
            'ratings',
        ]);
    }

    /**
     * @param Product $product
     * @return array{id: int, vector: array, payload: array}
     */
    public function point(Product $product): array
    {
        $text = $this->textBuilder->build($product);
        if (trim($text) === '') {
            throw new RecommendationServiceException(
                'Product ' . $product->getKey() . ' does not contain content to vectorize.'
            );
        }

        $embedding = $this->embeddingClient->embed($text);
        $reputation = $this->reputationCalculator->calculate($product);

        return [
            'id' => (int) $product->getKey(),
            'vector' => $embedding['vector'],
            'payload' => [
                'product_id' => (int) $product->getKey(),
                'token_count' => (int) $embedding['token_count'],
                'reputation' => $reputation['reputation'],
                'rating_count' => $reputation['rating_count'],
                'status' => (string) $product->status,
                'text_hash' => hash('sha256', $text),
                'embedding_model' => (string) $this->configured('services.openai.embedding_model', ''),
            ],
        ];
    }

    /**
     * @param Product $product
     */
    public function vectorize(Product $product): void
    {
        $this->qdrantClient->upsert([$this->point($product)], $this->embeddingClient);
    }

    /**
     * @param array<int, Product> $products
     * @return array{processed: int, failed: int}
     */
    public function vectorizeChunk(array $products, callable $onFailure = null): array
    {
        $points = [];
        $failed = 0;
        foreach ($products as $product) {
            try {
                $points[] = $this->point($product);
            } catch (RecommendationServiceException $exception) {
                $failed++;
                if ($onFailure) {
                    $onFailure($product, $exception);
                }
            }
        }
        if ($points) {
            $this->qdrantClient->upsert($points, $this->embeddingClient);
        }

        return [
            'processed' => count($points),
            'failed' => $failed,
        ];
    }

    private function configured(string $key, $default)
    {
        if (!function_exists('config') || !function_exists('app')) {
            return $default;
        }

        $container = app();
        return $container && method_exists($container, 'bound') && $container->bound('config')
            ? config($key, $default)
            : $default;
    }
}