<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class RedirectRule extends Model
{
    /** @use HasFactory<\Database\Factories\RedirectRuleFactory> */
    use HasFactory;

    protected $fillable = [
        'source_path',
        'target_url',
        'http_code',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'http_code' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('redirect_rules_map'));
        static::deleted(fn () => Cache::forget('redirect_rules_map'));
    }

    /**
     * @return array<string, array{target:string,code:int}>
     */
    public static function activeMap(): array
    {
        return Cache::remember('redirect_rules_map', now()->addMinutes(10), function () {
            return static::query()
                ->where('is_active', true)
                ->get(['source_path', 'target_url', 'http_code'])
                ->mapWithKeys(fn (self $rule) => [
                    '/' . ltrim($rule->source_path, '/') => [
                        'target' => $rule->target_url,
                        'code' => $rule->http_code ?: 301,
                    ],
                ])
                ->toArray();
        });
    }
}
