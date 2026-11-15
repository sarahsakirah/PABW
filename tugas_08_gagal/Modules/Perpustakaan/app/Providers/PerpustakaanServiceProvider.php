<?php

namespace Modules\Perpustakaan\Providers;

use Illuminate\Support\ServiceProvider;

class PerpustakaanServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../../resources/views', 'perpustakaan');
        $this->loadMigrationsFrom(__DIR__.'/../../database/migrations');
        require_once __DIR__.'/../../routes/web.php';
    }
}
