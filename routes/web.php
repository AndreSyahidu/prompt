<?php

use App\Livewire\PromptPlayground;
use App\Livewire\PromptVault;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Installer Guard Middleware
|--------------------------------------------------------------------------
| Check if app is installed, if not redirect to installer
*/

Route::middleware(['web'])->group(function () {
    // Installer routes - accessible before installation
    if (!config('app.installed', false) && file_exists(public_path('install.php'))) {
        Route::get('/{any}', function () {
            return redirect('/install.php');
        })->where('any', '.*');
        return;
    }

    // Authentication routes (Laravel Breeze)
    require __DIR__.'/auth.php';

    // Public routes
    Route::get('/', function () {
        return view('welcome');
    })->name('home');

    Route::get('/marketplace', function () {
        return view('marketplace');
    })->name('marketplace');

    Route::get('/prompts/{prompt:slug}', function (App\Models\Prompt $prompt) {
        $prompt->recordView(auth()->user());
        return view('prompts.show', compact('prompt'));
    })->name('prompts.show');

    // Authenticated routes
    Route::middleware(['auth', 'verified'])->group(function () {
        Route::get('/dashboard', function () {
            return view('dashboard');
        })->name('dashboard');

        // Prompt Vault
        Route::get('/vault', PromptVault::class)->name('vault');

        // Prompt Playground
        Route::get('/playground', PromptPlayground::class)->name('playground');
        Route::get('/playground/{prompt}', PromptPlayground::class)->name('playground.prompt');

        // Prompt Management
        Route::prefix('prompts')->name('prompts.')->group(function () {
            Route::post('/', [App\Http\Controllers\PromptController::class, 'store'])->name('store');
            Route::put('/{prompt}', [App\Http\Controllers\PromptController::class, 'update'])->name('update');
            Route::delete('/{prompt}', [App\Http\Controllers\PromptController::class, 'destroy'])->name('destroy');
            Route::post('/{prompt}/favorite', [App\Http\Controllers\PromptController::class, 'favorite'])->name('favorite');
            Route::post('/{prompt}/fork', [App\Http\Controllers\PromptController::class, 'fork'])->name('fork');
        });

        // Folder Management
        Route::resource('folders', App\Http\Controllers\FolderController::class)->except(['show']);

        // AI Optimization
        Route::prefix('ai')->name('ai.')->group(function () {
            Route::post('/optimize/{prompt}', [App\Http\Controllers\AiOptimizerController::class, 'optimize'])->name('optimize');
            Route::post('/compare/{prompt}', [App\Http\Controllers\AiOptimizerController::class, 'compare'])->name('compare');
            Route::post('/apply/{optimization}', [App\Http\Controllers\AiOptimizerController::class, 'apply'])->name('apply');
        });

        // Analytics
        Route::get('/analytics', [App\Http\Controllers\AnalyticsController::class, 'index'])->name('analytics');
        Route::get('/analytics/export', [App\Http\Controllers\AnalyticsController::class, 'export'])->name('analytics.export');

        // Profile
        Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');
    });
});
