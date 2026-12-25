<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Language extends Model
{
    protected $fillable = [
        'name',
        'native',
        'code',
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

    public static function getDefault()
    {
        return Cache::rememberForever('language_default', function () {
            return Language::where('is_default', 1)->first();
        });
    }
}
