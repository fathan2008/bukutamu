<?php

namespace App\Models;

use Database\Factories\ActivityLogFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'action', 'subject_type', 'subject_id', 'description', 'ip_address', 'user_agent'])]
class ActivityLog extends Model
{
    use HasFactory;

    /** @use HasFactory<ActivityLogFactory> */

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
