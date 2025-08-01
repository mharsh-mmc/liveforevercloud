<?php

namespace App\Services;

use App\Models\PageContent;
use App\Models\SiteSetting;
use App\Models\MediaAsset;
use Illuminate\Support\Facades\Cache;

class CmsService
{
    public function getSiteSettings(): array
    {
        return Cache::remember('cms_site_settings', 3600, function () {
            $settings = SiteSetting::where('is_active', true)
                ->orderBy('group')
                ->orderBy('sort_order')
                ->get();

            $organized = [];
            foreach ($settings as $setting) {
                $organized[$setting->group][$setting->key] = $setting->value;
            }

            return $organized;
        });
    }

    public function getSiteSetting(string $key, $default = null)
    {
        return SiteSetting::get($key, $default);
    }

    public function getPageContent(string $pageKey): array
    {
        return PageContent::getPageContent($pageKey);
    }

    public function getSectionContent(string $pageKey, string $sectionKey): array
    {
        return PageContent::getSectionContent($pageKey, $sectionKey);
    }

    public function getContent(string $pageKey, string $sectionKey, string $contentKey, $default = null)
    {
        return PageContent::getContent($pageKey, $sectionKey, $contentKey, $default);
    }

    public function getWelcomePageData(): array
    {
        $pageContent = $this->getPageContent('welcome');
        $siteSettings = $this->getSiteSettings();

        return [
            'hero' => $pageContent['hero'] ?? [],
            'features' => $pageContent['features'] ?? [],
            'testimonials' => $pageContent['testimonials'] ?? [],
            'cta' => $pageContent['cta'] ?? [],
            'site_settings' => $siteSettings,
            'styling' => $siteSettings['styling'] ?? [],
        ];
    }

    public function getGlobalData(): array
    {
        $siteSettings = $this->getSiteSettings();
        
        return [
            'site_name' => $this->getSiteSetting('site_name', 'Laravel Vue Starter'),
            'site_description' => $this->getSiteSetting('site_description', 'A modern Laravel Vue.js starter kit'),
            'primary_color' => $this->getSiteSetting('primary_color', '#f59e0b'),
            'secondary_color' => $this->getSiteSetting('secondary_color', '#3b82f6'),
            'font_family' => $this->getSiteSetting('font_family', 'Inter'),
            'logo_url' => $this->getSiteSetting('logo_url', null),
            'social_links' => $siteSettings['social'] ?? [],
            'styling' => $siteSettings['styling'] ?? [],
        ];
    }

    public function getMediaAssets(string $category = null): array
    {
        $query = MediaAsset::where('is_active', true);
        
        if ($category) {
            $query->where('category', $category);
        }
        
        return $query->orderBy('created_at', 'desc')->get()->toArray();
    }

    public function getImageAssets(): array
    {
        return MediaAsset::images()
            ->where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->get()
            ->toArray();
    }

    public function createDynamicStyles(): string
    {
        $styles = $this->getSiteSettings()['styling'] ?? [];
        
        $css = ":root {\n";
        
        if (isset($styles['primary_color'])) {
            $css .= "  --color-primary: {$styles['primary_color']};\n";
        }
        
        if (isset($styles['secondary_color'])) {
            $css .= "  --color-secondary: {$styles['secondary_color']};\n";
        }
        
        if (isset($styles['text_color'])) {
            $css .= "  --color-text: {$styles['text_color']};\n";
        }
        
        if (isset($styles['font_family'])) {
            $css .= "  --font-family: {$styles['font_family']};\n";
        }
        
        if (isset($styles['font_size_base'])) {
            $css .= "  --font-size-base: {$styles['font_size_base']}px;\n";
        }
        
        $css .= "}\n";
        
        // Additional CSS rules
        if (isset($styles['font_family'])) {
            $css .= "body { font-family: var(--font-family); }\n";
        }
        
        if (isset($styles['primary_color'])) {
            $css .= ".bg-primary { background-color: var(--color-primary) !important; }\n";
            $css .= ".text-primary { color: var(--color-primary) !important; }\n";
            $css .= ".border-primary { border-color: var(--color-primary) !important; }\n";
        }
        
        return $css;
    }

    public function clearCache(): void
    {
        Cache::forget('cms_site_settings');
        
        // Clear page content cache
        $pages = ['welcome', 'about', 'contact', 'privacy', 'terms', 'dashboard'];
        foreach ($pages as $page) {
            Cache::forget("page_content_{$page}");
        }
    }
}