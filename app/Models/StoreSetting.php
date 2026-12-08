<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreSetting extends Model
{
    protected $fillable = ['key', 'value'];

    public static function valueFor(string $key, ?string $fallback = null): string
    {
        $default = $fallback ?? (string) config("store.{$key}", '');

        return (string) (static::query()->where('key', $key)->value('value') ?? $default);
    }
}
