<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $hidden = [
        'password',
        'remember_token',
        'ver_code',
        'tsc',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'address' => 'object',
            'ver_code_send_at' => 'datetime',
        ];
    }

    public function loginLogs(): HasMany
    {
        return $this->hasMany(UserLogin::class);
    }

    public function bookingRequest(): HasMany
    {
        return $this->hasMany(BookingRequest::class)->where('status', 0);
    }

    public function deposits(): HasMany
    {
        return $this->hasMany(Deposit::class)->where('status', '!=', 0);
    }

    public function booking(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function bookingWithStatus(int $status): HasMany
    {
        return $this->hasMany(Booking::class)->where('status', $status);
    }

    public function bookedRoom(): HasManyThrough
    {
        return $this->hasManyThrough(BookedRoom::class, Booking::class);
    }

    protected function fullname(): Attribute
    {
        return Attribute::get(fn () => "{$this->firstname} {$this->lastname}");
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 1);
    }

    public function scopeBanned(Builder $query): Builder
    {
        return $query->where('status', 0);
    }

    public function scopeEmailUnverified(Builder $query): Builder
    {
        return $query->where('ev', 0);
    }

    public function scopeMobileUnverified(Builder $query): Builder
    {
        return $query->where('sv', 0);
    }

    public function scopeEmailVerified(Builder $query): Builder
    {
        return $query->where('ev', 1);
    }

    public function scopeMobileVerified(Builder $query): Builder
    {
        return $query->where('sv', 1);
    }
}
