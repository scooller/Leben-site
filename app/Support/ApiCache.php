<?php

namespace App\Support;

use Closure;
use DateInterval;
use DateTimeInterface;
use Illuminate\Support\Facades\Cache;

class ApiCache
{
    public const VERSION_KEY = 'api_cache_version';

    /**
     * Legacy fixed cache keys cleared explicitly on every bump.
     *
     * @var list<string>
     */
    private const LEGACY_KEYS = [
        'site_config_public',
        'site_settings_current',
        'menus_all_by_location',
        'plant_location_filters',
    ];

    public static function version(): string
    {
        return (string) Cache::rememberForever(
            self::VERSION_KEY,
            static fn (): string => (string) now()->getTimestampMs()
        );
    }

    public static function bump(): string
    {
        $current = Cache::get(self::VERSION_KEY);
        $currentInt = is_numeric($current) ? (int) $current : 0;
        $next = (string) max($currentInt + 1, now()->getTimestampMs());

        Cache::forever(self::VERSION_KEY, $next);

        foreach (self::LEGACY_KEYS as $key) {
            Cache::forget($key);
        }

        return $next;
    }

    public static function flushAll(): string
    {
        return self::bump();
    }

    public static function remember(string $key, DateTimeInterface|DateInterval|int $ttl, Closure $callback): mixed
    {
        $version = self::version();
        $entry = Cache::get($key);

        if (is_array($entry) && ($entry['__v'] ?? null) === $version && array_key_exists('__d', $entry)) {
            return $entry['__d'];
        }

        $data = $callback();

        if ($data !== null) {
            Cache::put($key, [
                '__v' => $version,
                '__d' => $data,
            ], $ttl);
        }

        return $data;
    }
}
