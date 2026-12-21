<?php

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Artisan;

require __DIR__.'/../vendor/autoload.php';

$app = require __DIR__.'/../bootstrap/app.php';

header('Content-Type: application/json; charset=utf-8');

$expected = (string) (getenv('MIGRATE_TOKEN') ?: '');
$given = (string) ($_GET['token'] ?? '');

if ($expected === '' || ! hash_equals($expected, $given)) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'error' => 'forbidden']);

    exit;
}

$app->make(Kernel::class)->bootstrap();

try {
    Artisan::call('migrate', ['--force' => true]);
    $migrateOutput = Artisan::output();

    Artisan::call('db:seed', ['--force' => true]);
    $seedOutput = Artisan::output();

    echo json_encode([
        'ok' => true,
        'migrate' => $migrateOutput,
        'seed' => $seedOutput,
    ], JSON_PRETTY_PRINT);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => $e->getMessage()]);
}
