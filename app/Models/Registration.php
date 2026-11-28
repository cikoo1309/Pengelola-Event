<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['event_id', 'name', 'email', 'checked_in_at', 'checked_out_at', 'feedback_rating', 'feedback_comment', 'feedback_submitted_at'])]
#[Hidden(['ticket_token_hash', 'ticket_token_encrypted'])]
class Registration extends Model
{
    private const MANUAL_CODE_ALPHABET = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

    protected function casts(): array
    {
        return [
            'checked_in_at' => 'datetime',
            'checked_out_at' => 'datetime',
            'feedback_submitted_at' => 'datetime',
            'feedback_rating' => 'integer',
            'ticket_token_encrypted' => 'encrypted',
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

    /**
     * Generate a unique 8-character uppercase manual ticket code.
     */
    public static function generateManualCode(): string
    {
        $alphabetLength = strlen(self::MANUAL_CODE_ALPHABET);

        do {
            $code = '';

            for ($index = 0; $index < 8; $index++) {
                $code .= self::MANUAL_CODE_ALPHABET[random_int(0, $alphabetLength - 1)];
            }
        } while (self::query()->where('manual_code', $code)->exists());

        return $code;
    }

    /**
     * Ensure an existing registration has a manual code and encrypted ticket token.
     */
    public function ensureManualCodeAndToken(string $plainToken): void
    {
        $dirty = false;

        if (! $this->manual_code) {
            $this->manual_code = self::generateManualCode();
            $dirty = true;
        }

        if (! $this->ticket_token_encrypted) {
            $this->ticket_token_encrypted = $plainToken;
            $dirty = true;
        }

        if ($dirty) {
            $this->save();
        }
    }
}
