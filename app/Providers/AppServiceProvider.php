<?php

namespace App\Providers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // The public site is behind Cloudflare HTTPS while Apache receives
        // HTTP from the proxy. Keep generated signed URLs (including
        // Livewire's temporary upload URL) on HTTPS.
        if (str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        // Livewire needs this directory before the first file-upload request.
        // It is created automatically so a fresh XAMPP installation works
        // even when empty storage folders were not copied during deployment.
        try {
            Storage::disk('local')->makeDirectory('livewire-tmp');
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
