<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ViewErrorBag;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Pastikan $errors (ViewErrorBag) selalu tersedia di semua view
        // Laravel sudah melakukan ini via ShareErrorsFromSession middleware,
        // ini sebagai fallback default agar tidak error
        View::share('errors', new ViewErrorBag());
    }
}
