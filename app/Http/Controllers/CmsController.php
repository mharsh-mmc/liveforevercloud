<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Setting;
use App\Models\Media;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CmsController extends Controller
{
    public function getPage($slug)
    {
        $page = Page::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        return response()->json([
            'page' => $page,
            'styling' => $page->styling ?? [],
        ]);
    }

    public function getAllPages()
    {
        $pages = Page::where('is_published', true)
            ->orderBy('sort_order', 'asc')
            ->get(['id', 'title', 'slug', 'featured_image', 'created_at']);

        return response()->json($pages);
    }

    public function getSettings($group = null)
    {
        $query = Setting::query();
        
        if ($group) {
            $query->where('group', $group);
        }

        $settings = $query->get()->pluck('value', 'key');

        return response()->json($settings);
    }

    public function getSetting($key, $default = null)
    {
        $setting = Setting::where('key', $key)->first();
        return response()->json([
            'value' => $setting ? $setting->value : $default
        ]);
    }

    public function getMedia()
    {
        $media = Media::orderBy('created_at', 'desc')->get();
        return response()->json($media);
    }

    public function getHomePage()
    {
        $page = Page::where('slug', 'home')
            ->where('is_published', true)
            ->first();

        $settings = Setting::getGroup('general');

        return response()->json([
            'page' => $page,
            'settings' => $settings,
        ]);
    }

    public function getPageData($slug)
    {
        $page = Page::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $settings = Setting::getGroup('general');

        return response()->json([
            'page' => $page,
            'settings' => $settings,
            'styling' => $page->styling ?? [],
        ]);
    }

    public function getStylingOptions()
    {
        $stylingSettings = Setting::getGroup('styling');
        
        return response()->json([
            'styling' => $stylingSettings,
        ]);
    }
}
