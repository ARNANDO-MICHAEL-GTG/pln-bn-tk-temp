<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('layouts.sections.navbar.navbar-partial', function ($view) {
            $pendingAccountCount = 0;

            if (Auth::check() && Auth::user()->role === 'admin') {
                $pendingAccountCount = User::where('role', 'user')
                    ->where('account_status', 'pending')
                    ->count();
            }

            $view->with('pendingAccountCount', $pendingAccountCount);
        });
    }
}
