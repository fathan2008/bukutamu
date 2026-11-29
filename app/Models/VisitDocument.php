<?php

namespace App\Models;

use Database\Factories\VisitDocumentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['visit_id', 'type', 'path', 'disk'])]
class VisitDocument extends Model
{
    use HasFactory;

    /** @use HasFactory<VisitDocumentFactory> */

    public function visit(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Visit::class);
    }
}
