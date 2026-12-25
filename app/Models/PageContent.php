<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class PageContent extends Model
{
    protected $fillable = [
        'page_id',
        'language',
        'title',
        'body',
        'meta_keywords',
        'meta_description',
    ];

    /**
     * Interact with the meta keywords
     */
    protected function metaKeywords(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => empty($value) ? [] : array_values(array_filter(array_map('trim', explode(',', (string) $value)), fn ($v) => $v !== '')),
            set: fn ($value) => is_array($value) ? implode(',', $value) : (string) ($value ?? ''),
        );
    }
}
