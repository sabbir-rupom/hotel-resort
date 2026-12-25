<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class BookingRequest extends Model
{
    protected $guarded = ['id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function roomType()
    {
        return $this->belongsTo(RoomType::class);
    }

    // scope
    public function scopeInitial($query)
    {
        return $query->where('status', 0);
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 1);
    }

    public function scopeCancelled($query)
    {
        return $query->where('status', 3);
    }

    public function statusBadge(): Attribute
    {
        return Attribute::get(function () {
            [$variant, $text] = match ((int) $this->status) {
                0 => ['warning', 'Pending'],
                1 => ['success', 'Approved'],
                3 => ['danger', 'Cancelled'],
                default => ['dark', 'Unknown'],
            };

            return "<span class='badge badge--{$variant}'>".trans($text).'</span>';
        });
    }
}
