<?php

namespace Tests;

abstract class TestCase extends \Illuminate\Foundation\Testing\TestCase
{
    private $runtime;

    public function createApplication()
    {
        $this->runtime = __DIR__ . '/.runtime/' . bin2hex(random_bytes(8));
        mkdir($this->runtime . '/framework/views', 0700, true);
        foreach (['APP_SERVICES_CACHE' => 'services.php', 'APP_PACKAGES_CACHE' => 'packages.php',
            'APP_CONFIG_CACHE' => 'config.php', 'APP_ROUTES_CACHE' => 'routes.php', 'APP_EVENTS_CACHE' => 'events.php'] as $key => $file) {
            putenv($key . '=' . $this->runtime . '/' . $file);
            $_ENV[$key] = $_SERVER[$key] = $this->runtime . '/' . $file;
        }
        $app = require dirname(__DIR__) . '/bootstrap/app.php';
        $app->loadEnvironmentFrom('.env.pnashr-isolated-tests-does-not-exist');
        $app->useStoragePath($this->runtime);
        $app->instance('path.public', $this->runtime . '/public');
        $manifest = $app->make(\Illuminate\Foundation\PackageManifest::class);
        $manifest->vendorPath = getenv('PNASHR_TEST_VENDOR') ?: base_path('vendor');
        $app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();
        $app['config']->set('app.key', 'base64:' . base64_encode(str_repeat('t', 32)));
        $app['config']->set('jwt.secret', str_repeat('isolated-test-only', 4));
        $app['config']->set('logging.default', 'single');
        $app['config']->set('logging.channels.single.path', $this->runtime . '/test.log');
        // Never contact a production database or media host during tests.
        $app['config']->set('database.connections', ['sqlite' => ['driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '']]);
        foreach (['products', 'remote-sftp', 'public'] as $disk) {
            $app['config']->set('filesystems.disks.' . $disk, ['driver' => 'local', 'root' => $this->runtime . '/' . $disk]);
        }
        return $app;
    }

    protected function tearDown(): void
    {
        parent::tearDown();
        if ($this->runtime && is_dir($this->runtime)) {
            (new \Illuminate\Filesystem\Filesystem())->deleteDirectory($this->runtime);
        }
    }
}
