<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Domains\Business\Repositories\BusinessRepositoryInterface;
use App\Domains\Business\Repositories\BusinessRepository;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            BusinessRepositoryInterface::class,
            BusinessRepository::class
        );
    }

    public function boot(): void
    {
        //
    }
}