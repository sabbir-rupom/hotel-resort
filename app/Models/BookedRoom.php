<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class BookedRoom extends Model
{
    protected $guarded = ['id'];

    public function booking()
    {
        return $this->belongsTo(Booking::class, 'booking_id');
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function extraServices()
    {
        return $this->hasMany(UsedExtraService::class);
    }

    // scope
    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    public function scopeCheckedOut($query)
    {
        return $query->where('status', 9);
    }

    public function scopeCancelled($query)
    {
        return $query->where('status', 3);
    }

    public function statusBadge(): Attribute
    {
        return Attribute::get(function () {
            [$variant, $text] = match ((int) $this->status) {
                1 => ['success', 'Booked'],
                3 => ['danger', 'Cancelled'],
                9 => ['dark', 'Checked Out'],
                default => ['warning', 'Booking Request'],
            };

            return "<span class='badge badge--{$variant}'>".trans($text).'</span>';
        });
    }
}
