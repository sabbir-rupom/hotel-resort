<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'name',
        'cost',
        'status',
        'image',
        'is_featured',
        'is_extra',
        'serial',
    ];

    protected $casts = [
        'cost' => 'float',
        'is_featured' => 'boolean',
        'is_extra' => 'boolean',
        'serial' => 'integer',
    ];

    public function scopeExtra($query)
    {
        return $query->where('is_extra', 1);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    public function contents()
    {
        return $this->hasMany(ServiceContent::class);
    }

    public function statusBadge(): Attribute
    {
        return new Attribute(
            get: fn () => $this->badgeData(),
        );
    }

    public function badgeData()
    {
        $html = '';

        if ($this->status == 1) {
            $html = '<span class="badge badge--success">'.trans('Enabled').'</span>';
        } else {
            $html = '<span><span class="badge badge--danger">'.trans('Disabled').'</span></span>';
        }

        return $html;
    }
}
