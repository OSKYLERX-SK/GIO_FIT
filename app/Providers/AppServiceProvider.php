<?php

namespace App\Providers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\ServiceProvider;

use function Illuminate\Log\log;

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
        //
        /*
        DB::listen(function ($query) {
            // Loguear la consulta completa
            Log::info(
                "Consulta SQL: {$query->sql}, Valores: " . implode(', ', $query->bindings) . ", Tiempo: {$query->time} ms"
            );
        });
        */
        
        
    }
}
