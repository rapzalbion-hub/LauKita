<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = [
        'group',
        'key',
        'value',
        'type',
        'label',
    ];

    protected static function booted(): void
    {
        static::saved(fn () => Cache::store('array')->forget('settings.all'));
        static::deleted(fn () => Cache::store('array')->forget('settings.all'));
    }

    public static function getValue(string $key, mixed $default = null): mixed
    {
        try {
            $settings = Cache::store('array')->rememberForever('settings.all', function () {
                return static::all()->keyBy('key');
            });

            $setting = $settings->get($key);
            if (! $setting) {
                return $default;
            }

            return match ($setting->type) {
                'integer', 'int' => (int) $setting->value,
                'float', 'decimal' => (float) $setting->value,
                'boolean', 'bool' => filter_var($setting->value, FILTER_VALIDATE_BOOLEAN),
                'json', 'array' => json_decode((string) $setting->value, true) ?? $default,
                default => $setting->value,
            };
        } catch (\Throwable) {
            return $default;
        }
    }

    public static function setValue(string $key, mixed $value, string $group = 'general', string $type = 'string', ?string $label = null): self
    {
        $storedValue = is_array($value) ? json_encode($value) : (string) $value;

        $setting = static::updateOrCreate(
            ['key' => $key],
            [
                'group' => $group,
                'value' => $storedValue,
                'type' => $type,
                'label' => $label ?? $key,
            ]
        );

        Cache::forget("setting.{$key}");
        Cache::store('array')->forget('settings.all');

        return $setting;
    }
}
