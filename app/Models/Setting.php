<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = [
        'key',
        'value',
    ];

    public static function allMap(): array
    {
        return Cache::rememberForever('site_settings_map', function () {
            try {
                return static::query()->pluck('value', 'key')->toArray();
            } catch (\Throwable) {
                return [];
            }
        });
    }

    public static function getValue(string $key, mixed $default = null): mixed
    {
        $map = static::allMap();

        return $map[$key] ?? $default;
    }

    public static function setMany(array $pairs): void
    {
        foreach ($pairs as $key => $value) {
            static::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        Cache::forget('site_settings_map');
    }

    public static function clearCache(): void
    {
        Cache::forget('site_settings_map');
    }
}
