<?php

require __DIR__ . '/bootstrap.php';
$fixture = new class extends \Tests\TestCase {};
$app = $fixture->createApplication();
try {
    $baseline = json_decode(file_get_contents(base_path('docs/port-baseline.json')), true)['target'];
    $missing = [];
    $checked = 0;
    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator(app_path())) as $file) {
        if (!$file->isFile() || $file->getExtension() !== 'php') continue;
        $relative = substr($file->getPathname(), strlen(base_path()) + 1);
        if (($baseline[$relative] ?? null) === hash_file('sha256', $file->getPathname())) continue;
        $checked++;
        $text = file_get_contents($file->getPathname());
        preg_match_all('/^use\s+(App\\\\[^;\s]+)(?:\s+as\s+\w+)?;/m', $text, $matches);
        foreach ($matches[1] as $class) {
            if (!class_exists($class) && !interface_exists($class) && !trait_exists($class)) $missing[] = $relative . ': ' . $class;
        }
    }
    $routes = [];
    $featureClasses = ['FakePaymentController', 'PaymentResultController', 'PanelAuthController',
        'HomeProductTypeController', 'BulkProductImportController', 'ProductPreviewController'];
    foreach (\Illuminate\Support\Facades\Route::getRoutes() as $route) {
        $action = $route->getActionName();
        $selected = false;
        foreach ($featureClasses as $class) if (str_contains($action, '\\' . $class . '@')) $selected = true;
        if (preg_match('/admin\\\\OrderController@(index|summary|show|seen)$/', $action)) $selected = true;
        if (str_ends_with($action, 'admin\\FileController@uploadTemp')) $selected = true;
        if (!$selected) continue;
        [$class, $method] = explode('@', $action);
        if (!method_exists($class, $method)) $missing[] = $action;
        $routes[] = ['methods' => $route->methods(), 'uri' => $route->uri(), 'name' => $route->getName(),
            'action' => $action, 'middleware' => $route->gatherMiddleware()];
    }
    file_put_contents(base_path('docs/port-routes.json'), json_encode($routes, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n");
    echo 'Changed/new application files checked for App imports: ' . $checked . "\n";
    echo 'New feature routes resolved: ' . count($routes) . "\n";
    echo 'Missing imports/actions: ' . json_encode($missing) . "\n";
    $exitCode = $missing ? 1 : 0;
} finally {
    // Only this isolated test workspace; never application storage or production files.
    (new \Illuminate\Filesystem\Filesystem())->deleteDirectory($app->storagePath());
}
exit($exitCode);
