<?php

namespace App\Providers;

use App\Models\Donation;
use App\Models\Setting;
use App\Support\NeonPostgresConnector;
use App\Support\VercelBlob\VercelBlobAdapter;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use League\Flysystem\Filesystem;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind('db.connector.pgsql', NeonPostgresConnector::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Storage::extend('vercel-blob', function ($app, array $config) {
            $adapter = new VercelBlobAdapter($config['token'] ?? '');

            return new FilesystemAdapter(new Filesystem($adapter), $adapter, $config);
        });

        View::composer('layouts.app', function ($view) {
            $view->with('settings', Setting::allAsArray());
        });

        View::composer('layouts.admin', function ($view) {
            $view->with([
                'settings' => Setting::allAsArray(),
                'pendingCount' => Donation::pending()->count(),
            ]);
        });
    }
}
