<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Setting extends Model
{
    public const DEFAULT_TITLE = 'A comfortable stay, booked in minutes.';
    public const DEFAULT_SUBTITLE = 'Choose your dates, pick a room and reserve it online. Our front desk takes care of the rest.';

    protected $fillable = ['key', 'value'];

    private static ?array $cache = null;

    public static function get(string $key, ?string $default = null): ?string
    {
        if (self::$cache === null) {
            try {
                self::$cache = static::pluck('value', 'key')->all();
            } catch (\Throwable $e) {
                self::$cache = []; // table not created yet
            }
        }

        return filled(self::$cache[$key] ?? null) ? self::$cache[$key] : $default;
    }

    public static function put(string $key, ?string $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
        self::$cache = null;
    }

    /** Uploaded image if one exists, otherwise the default file in public/, otherwise null. */
    public static function imageUrl(string $key, string $fallbackPublicPath): ?string
    {
        $path = self::get($key);

        if ($path && Storage::disk('public')->exists($path)) {
            return asset('storage/' . $path);
        }

        return file_exists(public_path($fallbackPublicPath)) ? asset($fallbackPublicPath) : null;
    }
}