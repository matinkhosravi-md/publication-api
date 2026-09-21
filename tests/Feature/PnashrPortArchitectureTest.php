<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class PnashrPortArchitectureTest extends TestCase
{
    public function test_feature_routes_resolve_with_the_intended_middleware(): void
    {
        $names = ['payment.fake.entry', 'payment.fake.start', 'payment.fake.show',
            'payment.fake.success', 'payment.fake.fail', 'payment.result', 'payment.result.failure'];
        foreach ($names as $name) {
            $route = Route::getRoutes()->getByName($name);
            $this->assertNotNull($route, $name);
            $this->assertContains('web', $route->gatherMiddleware());
            [$class, $method] = explode('@', $route->getActionName());
            $this->assertTrue(method_exists($class, $method), $route->getActionName());
        }
        $seen = [];
        foreach (Route::getRoutes() as $route) {
            if (!str_contains($route->uri(), 'bulk-product-imports') && !str_contains($route->uri(), '/preview')) continue;
            $this->assertContains('auth:api', $route->gatherMiddleware());
            $this->assertContains('admin', $route->gatherMiddleware());
            [$class, $method] = explode('@', $route->getActionName());
            $this->assertTrue(method_exists($class, $method), $route->getActionName());
            foreach ($route->methods() as $verb) {
                $key = $verb . ' ' . $route->uri();
                $this->assertArrayNotHasKey($key, $seen);
                $seen[$key] = true;
            }
        }
    }

    public function test_queue_and_payment_defaults_do_not_replace_production_behavior(): void
    {
        $this->assertFalse((bool) config('payment.fake_enabled'));
        $this->assertSame('database', config('queue.connections.bulk-import.driver'));
        $this->assertGreaterThan(3600, config('queue.connections.bulk-import.retry_after'));
        $this->assertNull(config('queue.connections.bulk-import.connection'));
        foreach (['behpardakht', 'saman', 'pasargad', 'parsian', 'digipay'] as $driver) {
            $this->assertIsArray(config('payment.drivers.' . $driver));
        }
        $this->assertSame('payment-pnashr://pnashr.pub/gateway', config('payment.result_return_url'));
        $this->assertSame('remote-sftp', config('filesystems.default'));
        $this->assertFalse(function_exists('moveOutFileFromTmpRemote'));
    }

    public function test_book_and_sound_converters_use_remote_storage_scripts_not_local_media_tools(): void
    {
        $book = file_get_contents(app_path('Jobs/ConvertBook.php'));
        $sound = file_get_contents(app_path('Jobs/ConvertSound.php'));
        $video = file_get_contents(app_path('Jobs/ConvertVideo.php'));

        $this->assertStringContainsString('/usr/local/bin/pnashr_convert_book.sh', $book);
        $this->assertStringContainsString('/usr/local/bin/pnashr_convert_sound.sh', $sound);
        $this->assertStringNotContainsString('qpdf --', $book);
        $this->assertStringNotContainsString('filesDirectory()', $book);
        $this->assertStringNotContainsString('FFmpeg::getLength', $sound);
        $this->assertStringNotContainsString('FFmpeg::createSample', $sound);
        $this->assertStringNotContainsString('moveOutFileFromTmpRemote', $book . $sound . $video);
    }

    public function test_video_converter_flow_remains_on_existing_remote_scripts(): void
    {
        $video = file_get_contents(app_path('Jobs/ConvertVideo.php'));

        $this->assertStringContainsString('moveOutFileFromTmp($this->input)', $video);
        $this->assertStringContainsString('/usr/local/bin/pnashr_convert_video.sh', $video);
    }

    public function test_only_target_application_classes_and_helpers_are_loaded(): void
    {
        $root = realpath(base_path()) . DIRECTORY_SEPARATOR;
        $this->assertStringStartsWith($root, (new \ReflectionFunction('moveOutFileFromTmp'))->getFileName());
        foreach (get_declared_classes() as $class) {
            if (str_starts_with($class, 'App\\')) {
                $this->assertStringStartsWith($root, (new \ReflectionClass($class))->getFileName(), $class);
            }
        }
    }
}
