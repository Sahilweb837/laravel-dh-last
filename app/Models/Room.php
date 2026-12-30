<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Room extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'short_title',
        'room_count_label',
        'description',
        'hero_image',
        'card_image',
        'gallery',
        'amenities',
        'price_per_night',
        'max_guests',
        'bed_type',
        'size_sqft',
        'view_type',
        'booking_url',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'is_active',
        'display_order',
    ];

    protected function casts(): array
    {
        return [
            'gallery' => 'array',
            'amenities' => 'array',
            'is_active' => 'boolean',
            'price_per_night' => 'decimal:2',
            'max_guests' => 'integer',
            'display_order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Room $room) {
            if (empty($room->slug)) {
                $room->slug = Str::slug($room->name);
            }
        });
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function getUrlAttribute(): string
    {
        return route('rooms.show', $this->slug);
    }

    public function getCardImageUrlAttribute(): string
    {
        return $this->resolveImage($this->card_image ?: $this->hero_image);
    }

    public function getHeroImageUrlAttribute(): string
    {
        return $this->resolveImage($this->hero_image ?: $this->card_image);
    }

    protected function resolveImage(?string $path): string
    {
        if (empty($path)) {
            return asset('images/executivesuite.jpg');
        }
        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }
        return asset(ltrim(str_replace('\\', '/', $path), '/'));
    }
}
