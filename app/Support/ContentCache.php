<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;

class ContentCache
{
    public static function version(): int
    {
        return (int) Cache::get('content_cache_version', 1);
    }

    public static function key(string $name, mixed ...$parts): string
    {
        $suffix = implode(':', array_map(static fn ($part) => (string) $part, $parts));
        $base = 'content:v' . self::version() . ':' . $name;

        return $suffix !== '' ? $base . ':' . $suffix : $base;
    }

    public static function remember(string $name, int $seconds, callable $callback, mixed ...$parts): mixed
    {
        return Cache::remember(
            self::key($name, ...$parts),
            now()->addSeconds($seconds),
            $callback
        );
    }

    public static function bust(): void
    {
        Cache::forever('content_cache_version', self::version() + 1);
    }
}
