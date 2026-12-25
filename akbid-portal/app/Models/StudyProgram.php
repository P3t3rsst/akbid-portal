<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'name',
    'slug',
    'degree',
    'description',
    'accreditation',
])]
class StudyProgram extends Model
{
    use HasFactory, HasUniqueSlug;

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
