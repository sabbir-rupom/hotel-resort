<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Page extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'image',
        'is_default',
        'status',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'is_default' => 'boolean',
        'status' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    public function scopeDefault($query)
    {
        return $query->where('is_default', 1);
    }

    public function scopeNotDefault($query)
    {
        return $query->where('is_default', 0);
    }

    public static function addCustomPage(array $data): Page|bool
    {
        $page = Page::create([
            'name' => $data['name'],
            'slug' => slugify($data['name']),
            'image' => isset($data['image']) ? fileUploader($data['image'], null, '1000x700') : null,
            'status' => isTrue($data['status'] ?? null),
        ]);

        Cache::forget('custom_pages');

        if ($page->id) {
            $page->saveContents($data);

            return $page;
        }

        return false;
    }

    public function saveContents(array $data): bool
    {
        if (count($data['title']) > 0) {

            foreach ($data['title'] as $lang => $title) {
                PageContent::updateOrCreate(
                    [
                        'page_id' => $this->id,
                        'language' => $lang,
                    ],
                    [
                        'title' => $title,
                        'body' => $data['body'][$lang] ?? null,
                        'meta_keywords' => $data['meta_keywords'][$lang] ?? [],
                        'meta_description' => $data['meta_description'][$lang] ?? null,
                    ]
                );
            }
        }

        return true;
    }

    /**
     * Get status badge html
     */
    public function statusBadge(): Attribute
    {
        return new Attribute(
            get: fn () => badgeHtml($this->status),
        );
    }

    public function pageContent()
    {
        return $this->hasMany(PageContent::class);
    }
}
