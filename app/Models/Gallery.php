<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected $fillable = [
        'title',
        'summary',
        'status',
        'slug',
    ];

    public function galleryImages()
    {
        return $this->hasMany(GalleryImage::class, 'gallery_id');
    }

    public function statusBadge(): Attribute
    {
        return new Attribute(
            get: fn () => badgeHtml($this->status),
        );
    }
}
