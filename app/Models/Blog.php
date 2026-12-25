<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class Blog extends Model
{
    protected $fillable = [
        'blog_category_id',
        'author',
        'title',
        'image',
        'summary',
        'slug',
        'content',
        'keywords',
        'status',
        'published_at',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'keywords' => 'array',
    ];

    const CACHE_TIME = 43200; // half day

    public function scopePublished($query)
    {
        return $query->whereNotNull('published_at')->where('status', 1);
    }

    public function blogCategory()
    {
        return $this->belongsTo(BlogCategory::class, 'blog_category_id', 'id');
    }

    public function statusBadge(): Attribute
    {
        return new Attribute(
            get: fn () => badgeHtml($this->status),
        );
    }

    /**
     * Get recent blog posts
     */
    public static function recentBlogs(int $limit): Collection
    {
        $limit = max(1, min(10, $limit));
        $cacheKey = 'recent_blogs_'.$limit;

        return Cache::remember($cacheKey, self::CACHE_TIME, function () use ($limit) {
            return self::select('id', 'title', 'slug', 'image', 'summary', 'published_at')
                ->published()
                ->latest()
                ->limit($limit)
                ->get();
        });
    }
}
