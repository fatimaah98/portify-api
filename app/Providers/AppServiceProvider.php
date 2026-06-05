<?php

namespace App\Providers;

use App\Models\MediaLibrary;
use App\Models\PersonalAccessToken;
use App\Models\Project;
use App\Models\User;
use App\Observers\MediaLibraryObserver;
use App\Observers\ProjectObserver;
use App\Observers\UserObserver;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Laravel\Sanctum\Sanctum;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        Schema::defaultStringLength(191);
        Sanctum::usePersonalAccessTokenModel(PersonalAccessToken::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::define('viewApiDocs', function ($user = null) {
            return true;
        });
        User::observe(UserObserver::class);
        MediaLibrary::observe(MediaLibraryObserver::class);
        Project::observe(ProjectObserver::class);
    }
}
