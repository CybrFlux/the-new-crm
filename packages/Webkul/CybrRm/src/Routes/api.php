<?php

use Illuminate\Support\Facades\Route;
use Webkul\CybrRm\Http\Controllers\Api\AgentTaskController;
use Webkul\CybrRm\Http\Controllers\Api\FactController;

Route::middleware(['api', 'auth:sanctum', 'cybr-rm-agent', 'throttle:120,1'])
    ->prefix('api/cybr-rm/v1')
    ->name('api.cybr-rm.')
    ->group(function () {
        Route::get('/tasks', [AgentTaskController::class, 'index'])->name('tasks.index');
        Route::post('/tasks', [AgentTaskController::class, 'store'])->name('tasks.store');
        Route::post('/tasks/claim', [AgentTaskController::class, 'claim'])->name('tasks.claim');
        Route::post('/tasks/{task}/complete', [AgentTaskController::class, 'complete'])->name('tasks.complete');
        Route::post('/tasks/{task}/fail', [AgentTaskController::class, 'fail'])->name('tasks.fail');

        Route::get('/facts', [FactController::class, 'index'])->name('facts.index');
        Route::post('/facts', [FactController::class, 'store'])->name('facts.store');
    });
