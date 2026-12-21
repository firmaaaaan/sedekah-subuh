<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    public static function defaults(): array
    {
        return [
            'program_name' => 'Sedekah Subuh',
            'motto' => 'Sedikit setiap subuh, besar dampaknya bagi sesama',
            'city' => 'Yogyakarta',
            'subuh_time' => '04:35',
            'qris_image' => null,
            'bank_accounts' => json_encode([
                ['bank' => 'BSI', 'number' => '1234567890', 'owner' => 'Yayasan Sedekah Subuh'],
            ]),
            'whatsapp' => '6281234567890',
            'address' => 'Jl. Contoh Alamat No. 1, Yogyakarta',
            'license' => 'Terdaftar dan berizin sebagai lembaga sosial keagamaan.',
        ];
    }

    public static function get(string $key, $default = null)
    {
        $value = Cache::remember("setting.{$key}", 300, function () use ($key) {
            return static::query()->where('key', $key)->value('value');
        });

        if ($value === null) {
            return $default ?? static::defaults()[$key] ?? null;
        }

        return $value;
    }

    public static function set(string $key, $value): void
    {
        static::query()->updateOrCreate(['key' => $key], ['value' => $value]);
        Cache::forget("setting.{$key}");
    }

    /** @return array<int, array{bank: string, number: string, owner: string}> */
    public static function bankAccounts(): array
    {
        $raw = static::get('bank_accounts');
        $decoded = is_string($raw) ? json_decode($raw, true) : $raw;

        if (! is_array($decoded)) {
            $decoded = [];
        }

        return array_values(array_filter(array_map(function ($item) {
            if (! is_array($item)) {
                return null;
            }

            return [
                'bank' => (string) ($item['bank'] ?? ''),
                'number' => (string) ($item['number'] ?? ''),
                'owner' => (string) ($item['owner'] ?? ''),
            ];
        }, $decoded), fn ($item) => $item !== null && $item['number'] !== ''));
    }

    public static function allAsArray(): array
    {
        $merged = static::defaults();

        foreach (static::query()->pluck('value', 'key') as $key => $value) {
            $merged[$key] = $value;
        }

        return $merged;
    }
}
