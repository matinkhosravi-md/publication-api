<?php

// Run with target vendor when installed, or read-only reference dependencies locally.
$root = dirname(__DIR__);
$vendor = getenv('PNASHR_TEST_VENDOR') ?: $root . '/vendor';
if (!is_file($vendor . '/autoload.php')) throw new RuntimeException('Set PNASHR_TEST_VENDOR to an installed vendor directory.');
// Prevent a borrowed Composer loader from including the reference application's helpers.
foreach (require $vendor . '/composer/autoload_files.php' as $id => $file) {
    if (str_ends_with($file, '/app/helpers.php')) $GLOBALS['__composer_autoload_files'][$id] = true;
}
$loader = require $vendor . '/autoload.php';
require_once $root . '/app/helpers.php';
$loader->setPsr4('App\\', $root . '/app');
$loader->setPsr4('Tests\\', $root . '/tests');
$overrides = [];
foreach ($loader->getClassMap() as $class => $file) {
    foreach (['App\\' => '/app/', 'Tests\\' => '/tests/'] as $prefix => $directory) {
        if (str_starts_with($class, $prefix)) {
            $overrides[$class] = $root . $directory . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
        }
    }
}
$loader->addClassMap($overrides);
// Prepend a target-only loader, including optimized Composer classmap overrides.
spl_autoload_register(function ($class) use ($root) {
    foreach (['App\\' => '/app/', 'Tests\\' => '/tests/'] as $prefix => $directory) {
        if (str_starts_with($class, $prefix)) {
            $path = $root . $directory . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
            if (is_file($path)) require_once $path;
            return;
        }
    }
}, true, true);
foreach (['APP_ENV' => 'testing', 'APP_DEBUG' => 'false', 'CACHE_DRIVER' => 'array',
    'SESSION_DRIVER' => 'array', 'QUEUE_CONNECTION' => 'sync', 'MAIL_MAILER' => 'array',
    'DB_CONNECTION' => 'sqlite', 'DB_DATABASE' => ':memory:', 'APP_URL' => 'http://localhost',
    'BCRYPT_ROUNDS' => '4'] as $key => $value) {
    putenv($key . '=' . $value);
    $_ENV[$key] = $_SERVER[$key] = $value;
}
