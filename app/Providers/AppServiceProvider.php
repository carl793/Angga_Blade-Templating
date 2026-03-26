<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Blade;
 

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

public function boot(){

    View::composer('*', function ($view) {
    $view->with('school', 'University of Mindanao');

    }); 
    Blade::directive('upper', function ($expression) {
    return "<?php echo strtoupper($expression); ?>"; 
    });

    Blade::directive('lower', function ($expression) {
    return "<?php echo strtolower($expression); ?>"; 
    });
}
}
