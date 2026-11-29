<?php

namespace App\Models;

use Database\Factories\VisitCategoryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['name', 'slug', 'description', 'is_active'])]
#[Hidden(['deleted_at'])]
class VisitCategory extends Model
{
    use HasFactory, SoftDeletes;

    /** @use HasFactory<VisitCategoryFactory> */

    public function visits(): HasMany
    {
        return $this->hasMany(Visit::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
