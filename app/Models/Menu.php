<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Menu extends Model
{
    protected $fillable = [
        'language',
        'name',
        'slug',
        'is_main',
        'links',
    ];

    /**
     * Get footer quick link items in JSON string
     *
     * @return array
     */
    public static function footerQuickLinks(string $language)
    {
        $cacheKey = 'footer_quick_links_'.$language;

        return Cache::remember($cacheKey, 3600, function () use ($language) {
            $item = self::where('language', $language)->where('slug', 'quick-link')->first()?->links;

            return $item ? (json_decode($item, true) ?? []) : [];
        });
    }

    /**
     * Get menu items in JSON string
     *
     * @return array
     */
    public static function getMainMenu(string $language)
    {
        $cacheKey = 'main_menu_'.$language;

        return Cache::remember($cacheKey, 3600, function () use ($language) {
            $item = self::where('language', $language)->where('is_main', 1)->first()?->links;

            return $item ? (json_decode($item, true) ?? []) : [];
        });
    }
}
