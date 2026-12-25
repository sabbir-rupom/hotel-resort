<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UsedExtraService extends Model
{
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function extraService()
    {
        return $this->belongsTo(Service::class)->where('is_extra', true);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function bookedRoom()
    {
        return $this->belongsTo(BookedRoom::class, 'booked_room_id');
    }
}
