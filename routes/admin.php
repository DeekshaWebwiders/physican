<?php

use Illuminate\Support\Facades\Route;

Route::prefix('admin')
    ->name('admin.')
    ->namespace('App\Http\Controllers\Admin')
    ->group(function () {

        Route::middleware('admin.guest')->group(function () {

            // Login
            Route::get('/', 'AuthController@index')->name('index');
            Route::post('login', 'AuthController@login')->name('check.login');

            // Forgot Password
            Route::get('forgot-password', 'AuthController@forgotPassword')
                ->name('forgot.password');

            Route::post('forgot-password', 'AuthController@forgotPasswordSubmit')
                ->name('forgot.password.submit');

        });

        Route::middleware('admin.auth')->group(function () {

            // Dashboard/Profile
            Route::controller(DashboardController::class)->group(function () {
                Route::get('dashboard', 'index')->name('dashboard');
                Route::get('logout', 'logout')->name('logout'); 
                Route::get('profile', 'profile')->name('profile');
                Route::post('profile/update', 'profileUpdate')->name('profile.update');
                Route::post('store-change-password', 'storeChangePassword')->name('store-change-password');
            });

            // Home CMS Management
            Route::controller(HomeCmsController::class)->group(function () {

                Route::get('content-management', 'index')
                    ->name('home.cms');

                Route::post('content-management/update', 'update')
                    ->name('home.cms.update');

            });

            /*
            |--------------------------------------------------------------------------
            | Team Management
            |--------------------------------------------------------------------------
            */

            Route::controller(TeamController::class)->group(function () {

                Route::get('team-management', 'index')
                    ->name('team.index');

                Route::get('team-management/list', 'list')
                    ->name('team.list');

                Route::get('team-management/create', 'create')
                    ->name('team.create');

                Route::post('team-management/store', 'store')
                    ->name('team.store');

                Route::get('team-management/edit/{id}', 'edit')
                    ->name('team.edit');

                Route::post('team-management/update/{id}', 'update')
                    ->name('team.update');

                Route::delete('team-management/delete/{id}', 'destroy')
                    ->name('team.delete');
            });

            /*
            |--------------------------------------------------------------------------
            | Service Management
            |--------------------------------------------------------------------------
            */

            Route::controller(ServiceController::class)->group(function () {

                Route::get('service-management', 'index')
                    ->name('service.index');

                Route::get('service-management/list', 'list')
                    ->name('service.list');

                Route::get('service-management/create', 'create')
                    ->name('service.create');

                Route::post('service-management/store', 'store')
                    ->name('service.store');

                Route::get('service-management/edit/{id}', 'edit')
                    ->name('service.edit');

                Route::post('service-management/update/{id}', 'update')
                    ->name('service.update');

                Route::delete('service-management/delete/{id}', 'destroy')
                    ->name('service.delete');
            });

            /*
            |--------------------------------------------------------------------------
            | News Management
            |--------------------------------------------------------------------------
            */

            Route::controller(NewsController::class)->group(function () {

                Route::get('news-management', 'index')
                    ->name('news.index');

                Route::post('news-management/update', 'update')
                    ->name('news.update');

            });

            /*
            |--------------------------------------------------------------------------
            | Contact Us Management
            |--------------------------------------------------------------------------
            */

            Route::controller(ContactUsController::class)->group(function () {

                Route::get('contact-us-management', 'index')
                    ->name('contact.us.index');

                Route::get('contact-us-management/list', 'list')
                    ->name('contact.us.list');

                Route::delete('contact-us-management/delete/{id}', 'destroy')
                    ->name('contact.us.delete');

            });


        });

        Route::fallback(function () {
            if (auth()->guard('admin')->check()) {
                return redirect()->route('admin.dashboard');
            }
            return redirect()->route('admin.index');
        });
        
    });