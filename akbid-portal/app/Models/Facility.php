<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'name',
    'slug',
    'location',
    'description',
    'image_path',
])]
class Facility extends Model
{
    use HasFactory, HasUniqueSlug;

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
