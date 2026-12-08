<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\DB;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
    //     DB::listen(function ($query) {
    //     if (!request()->expectsJson() && !request()->is('api/*')) {
    //         dump($query->sql, $query->bindings);
    //     }
    // });
    }
}
