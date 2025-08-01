<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class PageContent extends Model
{
    use HasFactory;

    protected $fillable = [
        'page_key',
        'section_key',
        'content_key',
        'content_value',
        'content_type',
        'label',
        'description',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public static function getPageContent(string $pageKey): array
    {
        return Cache::remember("page_content_{$pageKey}", 3600, function () use ($pageKey) {
            $contents = static::where('page_key', $pageKey)
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get();

            $organized = [];
            foreach ($contents as $content) {
                $organized[$content->section_key][$content->content_key] = $content->content_value;
            }

            return $organized;
        });
    }

    public static function getSectionContent(string $pageKey, string $sectionKey): array
    {
        return Cache::remember("section_content_{$pageKey}_{$sectionKey}", 3600, function () use ($pageKey, $sectionKey) {
            $contents = static::where('page_key', $pageKey)
                ->where('section_key', $sectionKey)
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get();

            $organized = [];
            foreach ($contents as $content) {
                $organized[$content->content_key] = $content->content_value;
            }

            return $organized;
        });
    }

    public static function getContent(string $pageKey, string $sectionKey, string $contentKey, $default = null)
    {
        return Cache::remember("content_{$pageKey}_{$sectionKey}_{$contentKey}", 3600, function () use ($pageKey, $sectionKey, $contentKey, $default) {
            $content = static::where('page_key', $pageKey)
                ->where('section_key', $sectionKey)
                ->where('content_key', $contentKey)
                ->where('is_active', true)
                ->first();

            return $content ? $content->content_value : $default;
        });
    }

    protected static function booted()
    {
        static::saved(function ($content) {
            Cache::forget("page_content_{$content->page_key}");
            Cache::forget("section_content_{$content->page_key}_{$content->section_key}");
            Cache::forget("content_{$content->page_key}_{$content->section_key}_{$content->content_key}");
        });

        static::deleted(function ($content) {
            Cache::forget("page_content_{$content->page_key}");
            Cache::forget("section_content_{$content->page_key}_{$content->section_key}");
            Cache::forget("content_{$content->page_key}_{$content->section_key}_{$content->content_key}");
        });
    }
}
