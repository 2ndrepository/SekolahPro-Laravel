<?php

namespace App\Providers;

use App\Models\AppNotification;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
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
        Paginator::defaultView('partials.pagination');

        // Daftarkan setiap permission di config/permissions.php sebagai Gate
        foreach (array_keys(config('permissions.permissions')) as $permission) {
            Gate::define($permission, fn ($user) => $user->hasPermission($permission));
        }

        // Notifikasi di top bar
        View::composer('layouts.app', function ($view) {
            $unread = 0;
            $recent = collect();
            if (auth()->check()) {
                try {
                    $unread = AppNotification::where('user_id', auth()->id())->whereNull('read_at')->count();
                    $recent = AppNotification::where('user_id', auth()->id())->latest('id')->limit(6)->get();
                } catch (\Throwable) {
                }
            }
            $view->with(['unreadCount' => $unread, 'recentNotifications' => $recent]);
        });
    }
}
