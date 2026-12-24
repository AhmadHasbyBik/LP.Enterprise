<?php

namespace App\Models;

use App\Enums\NoteType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeadNote extends Model
{
    protected $fillable = ['lead_id', 'user_id', 'type', 'body'];

    protected function casts(): array
    {
        return ['type' => NoteType::class];
    }

    protected static function booted(): void
    {
        static::creating(function (LeadNote $note): void {
            $note->user_id ??= auth()->id();
        });

        static::created(function (LeadNote $note): void {
            if ($note->type !== NoteType::Note) {
                $note->lead()->update(['last_contacted_at' => now()]);
            }
        });
    }

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
