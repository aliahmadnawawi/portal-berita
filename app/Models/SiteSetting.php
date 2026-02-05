<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SiteSetting extends Model
{
    /** @use HasFactory<\Database\Factories\SiteSettingFactory> */
    use HasFactory;

    protected $fillable = [
        'key',
        'value',
    ];

    public static function valueOf(string $key, ?string $default = null): ?string
    {
        return static::allAsMap()[$key] ?? $default;
    }

    public static function updateMany(array $data): void
    {
        foreach ($data as $key => $value) {
            static::query()->updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        Cache::forget('site_settings_map');
    }

    /**
     * @return array<string, string|null>
     */
    public static function allAsMap(): array
    {
        return Cache::remember('site_settings_map', now()->addMinutes(30), function () {
            return static::query()
                ->pluck('value', 'key')
                ->toArray();
        });
    }
}
