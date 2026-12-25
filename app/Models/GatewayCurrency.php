<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Vite;

class GatewayCurrency extends Model
{
    protected $guarded = ['id'];

    // Relation
    public function method()
    {
        return $this->belongsTo(Gateway::class, 'method_code', 'code');
    }

    protected function gatewayParameter(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->attributes['gateway_parameters'] ?? null,
            set: fn ($value) => ['gateway_parameters' => $value],
        );
    }

    public function currencyIdentifier()
    {
        return $this->name ?? ($this->method?->name.' '.$this->currency);
    }

    public function baseCurrency()
    {
        return $this->currency;
    }

    public function baseSymbol()
    {
        return $this->symbol;
    }

    public function methodImage()
    {
        if ($this->image) {
            return getImage(getFilePath('gateway').'/'.$this->image, getFileSize('gateway'));
        }

        if ($this->method?->image) {
            return getImage(getFilePath('gateway').'/'.$this->method->image, getFileSize('gateway'));
        }

        return Vite::asset('resources/images/default.png');
    }
}
