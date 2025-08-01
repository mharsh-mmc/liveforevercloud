<?php

namespace App\Http\Middleware;

use App\Services\CmsService;
use Closure;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

class InjectCmsData
{
    public function __construct(
        private CmsService $cmsService
    ) {}

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Share global CMS data with all Inertia responses
        Inertia::share([
            'cms_global' => fn () => $this->cmsService->getGlobalData(),
            'dynamic_styles' => fn () => $this->cmsService->createDynamicStyles(),
        ]);

        return $next($request);
    }
}
