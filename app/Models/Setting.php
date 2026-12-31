<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class Setting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'group',
        'type',
        'label',
    ];

    public static function allMap(): array
    {
        return Cache::remember('silake_settings_map', 3600, function () {
            return static::query()->pluck('value', 'key')->toArray();
        });
    }

    public static function getValue(string $key, mixed $default = null): mixed
    {
        $map = static::allMap();

        return $map[$key] ?? $default;
    }

    public static function setValue(string $key, ?string $value, array $meta = []): void
    {
        static::query()->updateOrCreate(
            ['key' => $key],
            array_merge(['value' => $value], $meta)
        );

        Cache::forget('silake_settings_map');
    }

    public static function clearCache(): void
    {
        Cache::forget('silake_settings_map');
    }

    public static function imageUrl(string $key, ?string $fallbackAsset = null): ?string
    {
        $value = static::getValue($key);

        if (! $value) {
            return $fallbackAsset ? asset($fallbackAsset) : null;
        }

        if (str_starts_with($value, 'http://') || str_starts_with($value, 'https://')) {
            return $value;
        }

        if (str_starts_with($value, 'images/')) {
            return asset($value);
        }

        return Storage::disk('public')->url($value);
    }
}
