<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Reminder;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Share reminders with sidebar globally (partials.sidebar)
        View::composer('partials.sidebar', function ($view) {
            $reminders = Reminder::orderBy('schedule', 'asc')->take(5)->get();
            $view->with('reminders', $reminders);
        });

        // Share reminders with sidebar globally (layouts.sidebar)
        View::composer('layouts.sidebar', function ($view) {
            $reminders = Reminder::orderBy('schedule', 'asc')->take(5)->get();
            $view->with('reminders', $reminders);
        });
    }
}


