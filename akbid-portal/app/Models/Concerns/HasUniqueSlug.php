<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

trait HasUniqueSlug
{
    protected static function bootHasUniqueSlug(): void
    {
        static::creating(function ($model): void {
            if (filled($model->slug)) {
                return;
            }

            $source = $model->title ?? $model->name;
            $base = Str::slug((string) $source) ?: 'konten';
            $slug = $base;
            $suffix = 2;

            while (static::where('slug', $slug)->exists()) {
                $slug = $base.'-'.$suffix;
                $suffix++;
            }

            $model->slug = $slug;
        });
    }
}
