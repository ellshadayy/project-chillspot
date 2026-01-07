<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL; 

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
    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Paksa HTTPS jika di Production atau Local (untuk Ngrok)
        //  JALAN DI LOCALHOST harus dihapus, nanti kalo pake ngrok baru nyalain lagi 
        // if($this->app->environment('production') || $this->app->environment('local')) {
        //     URL::forceScheme('https');
        // }
    }
    }
