<?php

namespace App\Models;

use Database\Factories\VisitorFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['name', 'organization', 'phone', 'signature_path', 'consent_at'])]
#[Hidden(['deleted_at'])]
class Visitor extends Model
{
    use HasFactory, SoftDeletes;

    /** @use HasFactory<VisitorFactory> */

    public function visits(): HasMany
    {
        return $this->hasMany(Visit::class);
    }
}
