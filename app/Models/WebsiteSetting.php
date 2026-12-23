<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class WebsiteSetting extends Model
{
    protected $fillable = [
        'key',
        'group',
        'label',
        'type',
        'value',
    ];

    /** @var array<string, mixed>|null */
    protected static ?array $memoizedAll = null;

    protected static function booted(): void
    {
        static::saved(fn () => static::clearCache());
        static::deleted(fn () => static::clearCache());
    }

    public static function kpiStats(array $settings): array
    {
        $stats = $settings['kpi_stats'] ?? null;

        return is_array($stats) ? array_slice($stats, 0, 4) : [
            ['value' => '12+', 'label' => 'Tahun Pengalaman', 'sublabel' => 'Sejak 2014 di Timika, Papua Tengah'],
            ['value' => '45+', 'label' => 'Proyek Selesai', 'sublabel' => 'Sipil, Baja, Elektrikal & MEP'],
            ['value' => '500K+', 'label' => 'Jam Kerja Aman', 'sublabel' => 'Komitmen Zero LTI / Zero Accident'],
            ['value' => '100%', 'label' => 'Tim Tersertifikasi', 'sublabel' => 'ASME IX, SBU LPJK & Ahli K3'],
        ];
    }

    public static function clearCache(): void
    {
        static::$memoizedAll = null;
        Cache::forget('website_settings.all');
    }

    /**
     * Retrieve all settings as an associative [key => value] array (cached).
     *
     * @return array<string, mixed>
     */
    public static function getAllKeyed(): array
    {
        if (static::$memoizedAll !== null) {
            return static::$memoizedAll;
        }

        try {
            $resolved = Cache::rememberForever('website_settings.all', function () {
                if (! Schema::hasTable('website_settings')) {
                    return [];
                }

                return static::query()
                    ->get()
                    ->mapWithKeys(function (self $setting) {
                        $value = $setting->value;
                        if ($setting->type === 'json' && is_string($value)) {
                            $decoded = json_decode($value, true);
                            $value = json_last_error() === JSON_ERROR_NONE ? $decoded : $value;
                        } elseif ($setting->type === 'boolean') {
                            $value = filter_var($value, FILTER_VALIDATE_BOOLEAN);
                        }

                        return [$setting->key => $value];
                    })
                    ->all();
            });

            // Apply the new contact number even when an older settings cache is present.
            if (($resolved['contact_phone'] ?? null) === '+62 813-4278-9071') {
                $resolved['contact_phone'] = '+62 821-4898-6990';
            }
            if (($resolved['contact_whatsapp_raw'] ?? null) === '6281342789071') {
                $resolved['contact_whatsapp_raw'] = '6282148986990';
            }

            return static::$memoizedAll = $resolved;
        } catch (\Throwable) {
            return [];
        }
    }

    /**
     * Retrieve a single setting value by key.
     */
    public static function getValue(string $key, mixed $default = null): mixed
    {
        $settings = static::getAllKeyed();

        return $settings[$key] ?? $default;
    }

    /**
     * Retrieve settings filtered by group.
     *
     * @return array<string, mixed>
     */
    public static function getGroup(string $group): array
    {
        return static::query()
            ->where('group', $group)
            ->pluck('value', 'key')
            ->all();
    }
}
