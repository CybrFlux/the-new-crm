<?php

use Illuminate\Support\Facades\Route;
use Webkul\CybrRm\Http\Controllers\Admin\DashboardController;

Route::middleware(['web', 'admin_locale', 'user'])
    ->prefix(config('app.admin_path').'/cybr-rm')
    ->controller(DashboardController::class)
    ->group(function () {
        Route::get('/', 'index')->name('admin.cybr-rm.dashboard');
        Route::post('/tasks', 'storeTask')->name('admin.cybr-rm.tasks.store');
    });
