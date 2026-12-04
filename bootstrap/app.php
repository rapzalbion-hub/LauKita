<?php

$app = new Illuminate\Foundation\Application(
    $_ENV['APP_BASE_PATH'] ?? dirname(__DIR__)
);

$fallbackStorage = 'C:/Users/ADVAN/.gemini/antigravity-cli/brain/99f23a8d-2593-48b4-aa9b-5e8f4abe80b5/scratch/runtime/storage';
if (is_dir($fallbackStorage) && @file_put_contents($fallbackStorage . '/logs/.probe', '1') !== false) {
    $app->useStoragePath($fallbackStorage);
}

$app->singleton(
    Illuminate\Contracts\Http\Kernel::class,
    App\Http\Kernel::class
);

$app->singleton(
    Illuminate\Contracts\Console\Kernel::class,
    App\Console\Kernel::class
);

$app->singleton(
    Illuminate\Contracts\Debug\ExceptionHandler::class,
    App\Exceptions\Handler::class
);

return $app;
