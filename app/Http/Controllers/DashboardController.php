<?php

namespace App\Http\Controllers;

use App\Services\CmsService;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __construct(
        private CmsService $cmsService
    ) {}

    public function index(): Response
    {
        $globalData = $this->cmsService->getGlobalData();
        
        return Inertia::render('Dashboard', [
            'global' => $globalData,
            'dynamicStyles' => $this->cmsService->createDynamicStyles(),
        ]);
    }
}
