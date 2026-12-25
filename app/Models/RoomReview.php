<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoomReview extends Model
{
    protected $fillable = [
        'user_id',
        'room_type_id',
        'rating',
        'comment',
    ];

    public function roomType()
    {
        return $this->belongsTo(RoomType::class, 'room_type_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
