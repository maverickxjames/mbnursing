<?php

namespace App\Providers;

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
        view()->composer('layouts.app', function ($view) {
            try {
                $menus = \App\Models\Menu::whereNull('parent_id')
                    ->active()
                    ->orderBy('order')
                    ->orderBy('name')
                    ->with(['children' => function($query) {
                        $query->active();
                    }])
                    ->get();
                    
                $alerts = \App\Models\Alert::active()->get();
            } catch (\Exception $e) {
                $menus = collect();
                $alerts = collect();
            }
            
            $view->with(compact('menus', 'alerts'));
        });
    }
}
