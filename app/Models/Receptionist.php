<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Receptionist extends Authenticatable
{
    protected $guarded = ['id'];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }
}
