<?php

namespace App\Providers;

use App\Services\Recommendations\AcquiredProductIdsInterface;
use App\Services\Recommendations\EmbeddingClientInterface;
use App\Services\Recommendations\OpenAIEmbeddingClient;
use App\Services\Recommendations\QdrantClient;
use App\Services\Recommendations\UserAcquiredProductIds;
use App\Services\Recommendations\VectorStoreInterface;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\ServiceProvider;
use League\Flysystem\Filesystem;
use League\Flysystem\Sftp\SftpAdapter;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->register(RepositoriesServiceProvider::class);
        $this->app->bind(EmbeddingClientInterface::class, OpenAIEmbeddingClient::class);
        $this->app->bind(VectorStoreInterface::class, QdrantClient::class);
        $this->app->bind(AcquiredProductIdsInterface::class, UserAcquiredProductIds::class);
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Storage::extend('remote-sftp', function ($app, $config) {
            return new Filesystem(new SftpAdapter($config));
        });
    }
}
