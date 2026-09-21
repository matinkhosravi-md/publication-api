<?php

namespace App\Services\Recommendations;

use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Cache;

class ProductRecommendationService
{
    /** @var EmbeddingClientInterface */
    private $embeddingClient;

    /** @var VectorStoreInterface */
    private $qdrantClient;

    /** @var AcquiredProductIdsInterface */
    private $acquiredProductIds;

    /** @var WeightedVectorCalculator */
    private $vectorCalculator;

    public function __construct(
        EmbeddingClientInterface $embeddingClient,
        VectorStoreInterface $qdrantClient,
        AcquiredProductIdsInterface $acquiredProductIds,
        WeightedVectorCalculator $vectorCalculator
    ) {
        $this->embeddingClient = $embeddingClient;
        $this->qdrantClient = $qdrantClient;
        $this->acquiredProductIds = $acquiredProductIds;
        $this->vectorCalculator = $vectorCalculator;
    }

    /**
     * Return the full ordered candidate list before applying the endpoint's
     * requested limit. The list consists of product IDs and is cache-safe.
     *
     * @param User $user
     * @return array<int, int>
     */
    public function candidateIds(User $user): array
    {
        $ownedIds = $this->acquiredProductIds->for($user);
        $cached = $this->cachedCandidateIds($user);
        if ($cached !== null) {
            return array_values(array_diff($cached, $ownedIds));
        }

        if (!$ownedIds) {
            return [];
        }

        $points = $this->qdrantClient->retrieve($ownedIds, $this->embeddingClient);
        $weightedVectors = [];
        foreach ($points as $point) {
            if (!isset($point['vector']) || !is_array($point['vector'])) {
                continue;
            }
            $tokenCount = $point['payload']['token_count'] ?? 0;
            $weightedVectors[] = [
                'vector' => $point['vector'],
                'token_count' => (int) $tokenCount,
            ];
        }

        $favoriteVector = $this->vectorCalculator->average($weightedVectors);
        if (!$favoriteVector) {
            return [];
        }

        $hits = $this->qdrantClient->search($favoriteVector, $ownedIds, $this->embeddingClient);
        $ordered = $this->orderHits($hits);
        $this->cacheCandidateIds($user, $ordered);

        return $ordered;
    }

    /**
     * @param User $user
     * @param int $limit
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function recommend(User $user, int $limit)
    {
        $candidateIds = $this->candidateIds($user);
        if (!$candidateIds) {
            return Product::query()->whereRaw('1 = 0')->get();
        }

        $products = Product::query()
            ->with(['publisher', 'categories', 'tags', 'creators', 'images'])
            ->whereIn('id', $candidateIds)
            ->where('status', 'enable')
            ->get()
            ->keyBy('id');

        return collect($candidateIds)->map(function ($id) use ($products) {
            return $products->get($id);
        })->filter()->take($limit)->values();
    }

    /**
     * @param array<int, array> $hits
     * @return array<int, int>
     */
    private function orderHits(array $hits): array
    {
        usort($hits, function (array $left, array $right) {
            $leftPayload = $left['payload'] ?? [];
            $rightPayload = $right['payload'] ?? [];
            $reputation = ((float) ($rightPayload['reputation'] ?? 0)) <=> ((float) ($leftPayload['reputation'] ?? 0));
            if ($reputation !== 0) {
                return $reputation;
            }

            $ratings = ((int) ($rightPayload['rating_count'] ?? 0)) <=> ((int) ($leftPayload['rating_count'] ?? 0));
            if ($ratings !== 0) {
                return $ratings;
            }

            return ((float) ($right['score'] ?? 0)) <=> ((float) ($left['score'] ?? 0));
        });

        $ids = [];
        foreach ($hits as $hit) {
            $id = $hit['payload']['product_id'] ?? $hit['id'] ?? null;
            if (is_numeric($id)) {
                $ids[] = (int) $id;
            }
        }
        return array_values(array_unique($ids));
    }

    /**
     * @return array<int, int>|null
     */
    private function cachedCandidateIds(User $user): ?array
    {
        if (!$this->usesRedis()) {
            return null;
        }

        $value = Cache::get($this->cacheKey($user));
        return is_array($value) ? array_map('intval', $value) : null;
    }

    /**
     * @param array<int, int> $ids
     */
    private function cacheCandidateIds(User $user, array $ids): void
    {
        if ($this->usesRedis()) {
            Cache::put($this->cacheKey($user), array_values($ids), (int) $this->configured('recommendations.cache.ttl', 3600));
        }
    }

    private function cacheKey(User $user): string
    {
        return $this->configured('recommendations.cache.key_prefix', 'product-recommendations') . ':user:' . $user->getKey();
    }

    private function usesRedis(): bool
    {
        return $this->configurationIsAvailable() && config('cache.default') === 'redis';
    }

    private function configured(string $key, $default)
    {
        return $this->configurationIsAvailable() ? config($key, $default) : $default;
    }

    private function configurationIsAvailable(): bool
    {
        if (!function_exists('config') || !function_exists('app')) {
            return false;
        }

        $container = app();
        return $container && method_exists($container, 'bound') && $container->bound('config');
    }
}