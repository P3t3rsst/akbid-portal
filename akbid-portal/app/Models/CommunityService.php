<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'title',
    'slug',
    'partner_location',
    'activity_date',
    'summary',
    'body',
    'image_path',
    'status',
    'user_id',
])]
class CommunityService extends Model
{
    use HasFactory, HasUniqueSlug;

    public const STATUS_AKAN_DATANG = 'akan-datang';

    public const STATUS_BERLANGSUNG = 'berlangsung';

    public const STATUS_SELESAI = 'selesai';

    protected function casts(): array
    {
        return [
            'activity_date' => 'date',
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

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_SELESAI => 'Selesai',
            self::STATUS_BERLANGSUNG => 'Berlangsung',
            default => 'Akan Datang',
        };
    }

    public function statusBadgeClasses(): string
    {
        return match ($this->status) {
            self::STATUS_SELESAI => 'bg-success-container text-on-success-container',
            self::STATUS_BERLANGSUNG => 'bg-warm-rose-container text-on-warm-rose-container',
            default => 'bg-primary-container text-on-primary-container',
        };
    }

    /**
     * @return array<string, string>
     */
    public static function statusOptions(): array
    {
        return [
            self::STATUS_AKAN_DATANG => 'Akan Datang',
            self::STATUS_BERLANGSUNG => 'Berlangsung',
            self::STATUS_SELESAI => 'Selesai',
        ];
    }
}
