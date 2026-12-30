<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SeoSetting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'group',
        'label',
    ];

    public static function getValue(string $key, ?string $default = null): ?string
    {
        return Cache::remember("seo_setting_{$key}", 3600, function () use ($key, $default) {
            try {
                return static::where('key', $key)->value('value') ?? $default;
            } catch (\Throwable $e) {
                return $default;
            }
        });
    }

    public static function setValue(string $key, ?string $value, string $group = 'general', ?string $label = null): void
    {
        static::updateOrCreate(
            ['key' => $key],
            array_filter([
                'value' => $value,
                'group' => $group,
                'label' => $label,
            ], fn ($v) => $v !== null)
        );
        Cache::forget("seo_setting_{$key}");
    }
}
