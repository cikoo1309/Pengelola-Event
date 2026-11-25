<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['event_id', 'name', 'email', 'checked_in_at', 'checked_out_at', 'feedback_rating', 'feedback_comment', 'feedback_submitted_at'])]
#[Hidden(['ticket_token_hash'])]
class Registration extends Model
{
    protected function casts(): array
    {
        return [
            'checked_in_at' => 'datetime',
            'checked_out_at' => 'datetime',
            'feedback_submitted_at' => 'datetime',
            'feedback_rating' => 'integer',
        ];
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class)->withTrashed();
    }

    public function hasCompletedFeedback(): bool
    {
        return $this->feedback_submitted_at !== null;
    }
}
