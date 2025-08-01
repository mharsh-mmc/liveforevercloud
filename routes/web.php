<?php

use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\CmsController;

// Include auth routes
require __DIR__.'/auth.php';

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/leave-a-mark', function () {
    return Inertia::render('LeaveAMark', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
})->name('leave-a-mark');

// CMS API Routes
Route::prefix('api/cms')->group(function () {
    Route::get('/pages', [CmsController::class, 'getAllPages']);
    Route::get('/pages/{slug}', [CmsController::class, 'getPage']);
    Route::get('/pages/{slug}/data', [CmsController::class, 'getPageData']);
    Route::get('/settings', [CmsController::class, 'getSettings']);
    Route::get('/settings/{group}', [CmsController::class, 'getSettings']);
    Route::get('/setting/{key}', [CmsController::class, 'getSetting']);
    Route::get('/media', [CmsController::class, 'getMedia']);
    Route::get('/home', [CmsController::class, 'getHomePage']);
    Route::get('/styling', [CmsController::class, 'getStylingOptions']);
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return Inertia::render('Dashboard');
    })->name('dashboard');
});
