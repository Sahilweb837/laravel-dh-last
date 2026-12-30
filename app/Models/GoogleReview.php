<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class GoogleReview extends Model
{
    protected $fillable = [
        'reviewer_name',
        'reviewer_image',
        'rating',
        'review_text',
        'review_source',
        'review_date',
        'guest_type',
        'status',
        'display_order',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
            'rating' => 'integer',
            'display_order' => 'integer',
            'review_date' => 'date',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', true);
    }

    public function getImageUrlAttribute(): ?string
    {
        if (empty($this->reviewer_image)) {
            return null;
        }
        if (Str::startsWith($this->reviewer_image, ['http://', 'https://'])) {
            return $this->reviewer_image;
        }
        $path = ltrim(str_replace('\\', '/', $this->reviewer_image), '/');
        if (file_exists(public_path($path))) {
            return asset($path);
        }
        $filename = basename($path);
        if (file_exists(public_path('uploads/reviews/' . $filename))) {
            return asset('uploads/reviews/' . $filename);
        }
        return null;
    }

    public function getInitialsAttribute(): string
    {
        $parts = preg_split('/\s+/', trim($this->reviewer_name));
        $initials = '';
        foreach (array_slice($parts, 0, 2) as $part) {
            $initials .= strtoupper(substr($part, 0, 1));
        }
        return $initials ?: 'G';
    }
}
