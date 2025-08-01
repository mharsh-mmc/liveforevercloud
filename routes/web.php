<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\WelcomeController;
use App\Services\CmsService;
use Illuminate\Support\Facades\Route;

// Include auth routes
require __DIR__.'/auth.php';

Route::get('/', [WelcomeController::class, 'index']);
Route::get('/leave-a-mark', [WelcomeController::class, 'leaveAMark'])->name('leave-a-mark');

// Dynamic CSS route
Route::get('/css/dynamic.css', function (CmsService $cmsService) {
    $css = $cmsService->createDynamicStyles();
    
    return response($css, 200, [
        'Content-Type' => 'text/css',
        'Cache-Control' => 'public, max-age=300', // Cache for 5 minutes
    ]);
})->name('dynamic-css');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});
