<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\Eloquent\AdminRepository;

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
    public function boot(AdminRepository $adminRepository): void
    {
        $settings = cache()->remember('site_settings', 3600, function () use ($adminRepository) {
            return $adminRepository->getOne(['id' => 1]);
        });

        view()->share('settings', $settings);
    }

}
