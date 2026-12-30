<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Blog extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'content',
        'excerpt',
        'featured_image',
        'category',
        'category_id',
        'author',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'canonical_url',
        'og_image',
        'status',
        'views',
        'reading_time',
        'sections',
        'content_format',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'sections' => 'array',
            'published_at' => 'datetime',
            'views' => 'integer',
            'reading_time' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Blog $blog) {
            if (empty($blog->slug)) {
                $blog->slug = static::generateUniqueSlug($blog->title, $blog->id);
            }
            if (empty($blog->reading_time)) {
                $wordCount = str_word_count(strip_tags($blog->content ?? ''));
                $blog->reading_time = max(1, (int) ceil($wordCount / 200));
            }
            if ($blog->status === 'published' && empty($blog->published_at)) {
                $blog->published_at = now();
            }
        });
    }

    public static function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'post-' . time();
        $slug = $base;
        $counter = 1;

        while (static::query()
            ->where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $base . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    public function categoryModel(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    public function getCategorySlugAttribute(): string
    {
        return Str::slug($this->category ?: 'general');
    }

    public function getUrlAttribute(): string
    {
        return route('blog.detail.category', [
            'category' => $this->category_slug,
            'slug' => $this->slug,
        ]);
    }

    public function getImageUrlAttribute(): string
    {
        if (empty($this->featured_image)) {
            return asset('images/DSC09631-scaled.jpg');
        }
        if (Str::startsWith($this->featured_image, ['http://', 'https://'])) {
            return $this->featured_image;
        }
        $path = ltrim(str_replace('\\', '/', $this->featured_image), '/');
        if (file_exists(public_path($path))) {
            return asset($path);
        }
        $filename = basename($path);
        foreach (['uploads/blogs/' . $filename, 'uploads/' . $filename, 'images/' . $filename] as $candidate) {
            if (file_exists(public_path($candidate))) {
                return asset($candidate);
            }
        }
        return asset('images/DSC09631-scaled.jpg');
    }
}
