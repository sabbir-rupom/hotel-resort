<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReceptionistPasswordReset extends Model
{
    protected $table = 'receptionist_password_resets';

    protected $guarded = ['id'];

    public $timestamps = false;
}
