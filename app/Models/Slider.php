<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{
    protected $fillable = [
        'type',
        'title',
        'subtitle',
        'button_text',
        'button_url',
        'image',
        'serial',
    ];
}
