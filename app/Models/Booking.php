<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'guest_details' => 'object',
        'checked_out_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function bookingRequest()
    {
        return $this->hasOne(BookingRequest::class);
    }

    public function approvedBy()
    {
        return $this->hasOne(BookingActionHistory::class)->where('remark', 'approve_booking_request');
    }

    public function bookedBy()
    {
        return $this->hasOne(BookingActionHistory::class)->where('remark', 'book_room');
    }

    public function checkedOutBy()
    {
        return $this->hasOne(BookingActionHistory::class)->where('remark', 'checked_out');
    }

    public function cancelledBy()
    {
        return $this->hasOne(BookingActionHistory::class)->where('remark', 'cancel_booking');
    }

    public function bookedRoom()
    {
        return $this->hasMany(BookedRoom::class, 'booking_id');
    }

    public function usedExtraService()
    {
        return $this->hasMany(UsedExtraService::class);
    }

    public function payments()
    {
        return $this->hasMany(PaymentLog::class);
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
                1 => ['success', 'Active'],
                3 => ['danger', 'Cancelled'],
                9 => ['dark', 'Checked Out'],
                default => ['warning', 'Pending'],
            };

            return "<span class='badge badge--{$variant}'>".trans($text).'</span>';
        });
    }

    public function bookingStartDate(): Attribute
    {
        return Attribute::get(function () {
            return $this->attributes['booked_room_min_booked_for']
                ?? BookedRoom::where('booking_id', $this->id)->min('booked_for');
        });
    }

    public function bookingEndDate(): Attribute
    {
        return Attribute::get(function () {
            $maxDate = $this->attributes['booked_room_max_booked_for']
                ?? BookedRoom::where('booking_id', $this->id)->max('booked_for');

            if (! $maxDate) {
                return null;
            }

            return date('Y-m-d', strtotime('+1 day', strtotime($maxDate)));
        });
    }
}
