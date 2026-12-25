<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    protected $fillable = [
        'serial',
        'title',
        'icon',
        'image',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'serial' => 'integer',
        ];
    }
}
