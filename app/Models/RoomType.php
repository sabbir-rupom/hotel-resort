<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class RoomType extends Model
{
    protected $casts = [
        'keywords' => 'array',
        'beds' => 'array',
    ];

    public function amenities()
    {
        return $this->belongsToMany(Amenity::class, 'room_type_amenity', 'room_type_id', 'amenity_id');
    }

    public function complements()
    {
        return $this->belongsToMany(Complement::class, 'room_type_complement', 'room_type_id', 'complement_id');
    }

    public function rooms()
    {
        return $this->hasMany(Room::class);
    }

    public function images()
    {
        return $this->hasMany(RoomTypeImage::class, 'room_type_id', 'id');
    }

    // scope
    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    public function scopeFeatured($query)
    {
        return $query->where('feature_status', 1);
    }

    public function featuredImage(): Attribute
    {
        return Attribute::get(function () {
            $image = $this->relationLoaded('images')
                ? $this->images->first()?->image
                : RoomTypeImage::where('room_type_id', $this->id)->value('image');

            return $image ? getImage(getFilePath('roomTypeImage').'/'.$image) : getImage(null);
        });
    }

    public function mainImage(): string
    {
        $image = $this->relationLoaded('images')
            ? $this->images->first()?->image
            : RoomTypeImage::where('room_type_id', $this->id)->value('image');

        return $image ? getFilePath('roomTypeImage').'/'.$image : '';
    }

    public function avgRating(): float
    {
        $avg = $this->relationLoaded('roomReviews')
            ? $this->roomReviews->avg('rating')
            : $this->roomReviews()->avg('rating');

        return round((float) ($avg ?? 0), 1);
    }

    public function category(): Attribute
    {
        return Attribute::get(function () {
            if (! empty($this->attributes['category'])) {
                return $this->attributes['category'];
            }
            $name = strtolower((string) $this->name);
            if (str_contains($name, 'villa')) {
                return 'Private Villa';
            }
            if (str_contains($name, 'cottage') || str_contains($name, 'chalet')) {
                return 'Garden Cottage';
            }

            return 'Luxury Suite';
        });
    }

    public function roomReviews()
    {
        return $this->hasMany(RoomReview::class, 'room_type_id');
    }

    public function rating(int $avg = 0)
    {
        return ratingHtml($avg);
    }

    public function statusBadge(): Attribute
    {
        return new Attribute(
            get: fn () => $this->badgeData(),
        );
    }

    public function badgeData()
    {
        $html = '';

        if ($this->status == 1) {
            $html = '<span class="badge badge--success">'.trans('Enabled').'</span>';
        } else {
            $html = '<span><span class="badge badge--danger">'.trans('Disabled').'</span></span>';
        }

        return $html;
    }

    public function featureBadge(): Attribute
    {
        return new Attribute(
            get: fn () => $this->featureData(),
        );
    }

    public function featureData()
    {
        $html = '';

        if ($this->feature_status == 1) {
            $html = '<span class="badge badge--primary">'.trans('Featured').'</span>';
        } else {
            $html = '<span><span class="badge badge--dark">'.trans('Unfeatured').'</span></span>';
        }

        return $html;
    }
}
