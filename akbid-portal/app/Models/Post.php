<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'title',
    'slug',
    'type',
    'category',
    'excerpt',
    'body',
    'image_path',
    'published_at',
    'user_id',
])]
class Post extends Model
{
    use HasFactory, HasUniqueSlug;

    public const TYPE_BERITA = 'berita';

    public const TYPE_PENGUMUMAN = 'pengumuman';

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->whereNotNull('published_at')->where('published_at', '<=', now());
    }

    public function scopeBerita(Builder $query): Builder
    {
        return $query->where('type', self::TYPE_BERITA);
    }

    public function scopePengumuman(Builder $query): Builder
    {
        return $query->where('type', self::TYPE_PENGUMUMAN);
    }

    public function typeLabel(): string
    {
        return $this->type === self::TYPE_PENGUMUMAN ? 'Pengumuman' : 'Berita';
    }
}
