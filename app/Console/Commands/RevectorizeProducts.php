<?php

namespace App\Console\Commands;

use App\Services\Recommendations\EmbeddingClientInterface;
use App\Services\Recommendations\ProductVectorizationService;
use App\Services\Recommendations\RecommendationServiceException;
use App\Services\Recommendations\VectorStoreInterface;
use Illuminate\Console\Command;

class RevectorizeProducts extends Command
{
    protected $signature = 'recommendations:revectorize
                            {--chunk=50 : Number of products to process per batch}
                            {--recreate : Delete and recreate the Qdrant collection before processing}';

    protected $description = 'Create or refresh Qdrant vectors for all products';

    /** @var ProductVectorizationService */
    private $vectorizationService;

    /** @var VectorStoreInterface */
    private $qdrantClient;

    /** @var EmbeddingClientInterface */
    private $embeddingClient;

    public function __construct(
        ProductVectorizationService $vectorizationService,
        VectorStoreInterface $qdrantClient,
        EmbeddingClientInterface $embeddingClient
    ) {
        parent::__construct();
        $this->vectorizationService = $vectorizationService;
        $this->qdrantClient = $qdrantClient;
        $this->embeddingClient = $embeddingClient;
    }

    public function handle(): int
    {
        $chunkSize = (int) $this->option('chunk');
        if ($chunkSize < 1) {
            $this->error('The --chunk option must be at least 1.');
            return self::FAILURE;
        }

        try {
            if ($this->option('recreate')) {
                $this->qdrantClient->recreateCollection($this->embeddingClient);
                $this->info('Qdrant collection recreated.');
            } else {
                // This performs the mandatory collection existence check and
                // creates a missing collection using model dimensions.
                $this->qdrantClient->ensureCollection($this->embeddingClient);
            }

            $processed = 0;
            $failed = 0;
            $this->vectorizationService->query()->chunkById($chunkSize, function ($products) use (&$processed, &$failed) {
                $result = $this->vectorizationService->vectorizeChunk($products->all(), function ($product, RecommendationServiceException $exception) {
                    $this->error('Product ' . $product->getKey() . ': ' . $exception->getMessage());
                });
                $processed += $result['processed'];
                $failed += $result['failed'];
                if ($result['processed'] > 0) {
                    $this->line('Vectorized ' . $result['processed'] . ' product(s).');
                }
            });

            $this->info(sprintf('Revectorization complete: %d processed, %d failed.', $processed, $failed));
            return $failed > 0 ? self::FAILURE : self::SUCCESS;
        } catch (RecommendationServiceException $exception) {
            $this->error($exception->getMessage());
            return self::FAILURE;
        }
    }
}