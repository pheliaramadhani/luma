<?php

namespace App\Models;

use App\Enums\AssignmentStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['title', 'description', 'deadline', 'status'])]
class Assignment extends Model
{
    use HasFactory;

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    protected function casts(): array
    {
        return [
            'deadline' => 'datetime',
            'status' => AssignmentStatus::class,
        ];
    }

    /**
     * Assignments dianggap overdue bila belum completed dan deadline sudah lewat.
     */
    public function isOverdue(): bool
    {
        return ! $this->status->isCompleted() && $this->deadline->isPast();
    }
}
