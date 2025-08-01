<?php

namespace App\Http\Controllers;

use App\Services\CmsService;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Inertia\Response;

class WelcomeController extends Controller
{
    public function __construct(
        private CmsService $cmsService
    ) {}

    public function index(): Response
    {
        // Get CMS content for the welcome page
        $cmsData = $this->cmsService->getWelcomePageData();
        $globalData = $this->cmsService->getGlobalData();

        return Inertia::render('Welcome', [
            'canLogin' => Route::has('login'),
            'canRegister' => Route::has('register'),
            'laravelVersion' => Application::VERSION,
            'phpVersion' => PHP_VERSION,
            'cms' => $cmsData,
            'global' => $globalData,
            'dynamicStyles' => $this->cmsService->createDynamicStyles(),
        ]);
    }

    public function leaveAMark(): Response
    {
        $globalData = $this->cmsService->getGlobalData();
        
        return Inertia::render('LeaveAMark', [
            'canLogin' => Route::has('login'),
            'canRegister' => Route::has('register'),
            'laravelVersion' => Application::VERSION,
            'phpVersion' => PHP_VERSION,
            'global' => $globalData,
            'dynamicStyles' => $this->cmsService->createDynamicStyles(),
        ]);
    }
}
