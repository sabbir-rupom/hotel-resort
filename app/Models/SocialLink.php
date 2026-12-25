<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SocialLink extends Model
{
    protected $fillable = [
        'title',
        'icon',
        'image',
        'url',
        'serial',
    ];

    public static function getAll()
    {
        return Cache::rememberForever('social_links', function () {
            return SocialLink::orderBy('serial')->get();
        });
    }

    /**
     * Get icon/image html
     *
     * @return string
     */
    protected function iconHtml(): Attribute
    {
        return Attribute::make(
            get: function ($value, $attr): string {
                if (! empty($attr['image'])) {
                    $url = e(getImage($attr['image']));

                    return "<img class='img-fluid' src='{$url}' alt='' />";
                }

                return (string) ($attr['icon'] ?? '');
            }
        );
    }

    /**
     * Get image url
     *
     * @return string
     */
    protected function imageUrl(): Attribute
    {
        return Attribute::make(
            get: fn ($value, $attributes) => getImage($attributes['image'] ?? null),
        );
    }
}
