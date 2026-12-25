<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gateway extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'status' => 'boolean',
        'code' => 'string',
        'extra' => 'object',
        'gateway_parameters' => 'object',
        'supported_currencies' => 'object',
    ];

    public function currencies()
    {
        return $this->hasMany(GatewayCurrency::class, 'method_code', 'code');
    }

    public function form()
    {
        return $this->belongsTo(Form::class, 'form_id', 'id')->where('act', 'manual_deposit');
    }

    public function singleCurrency()
    {
        return $this->hasOne(GatewayCurrency::class, 'method_code', 'code')->orderBy('id', 'desc');
    }

    public function scopeAutomatic($query)
    {
        return $query->where('code', '<', 1000);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    public function scopeManual($query)
    {
        return $query->where('code', '>=', 1000);
    }
}
