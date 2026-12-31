<?php

namespace App\Models;

use App\Enums\TopicStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

#[Fillable(['name', 'code', 'description', 'credits', 'semester', 'color'])]
class Subject extends Model
{
    use HasFactory;

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function topics(): HasMany
    {
        return $this->hasMany(Topic::class);
    }

    public function materials(): HasMany
    {
        return $this->hasMany(Material::class);
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(Assignment::class);
    }

    public function studyPlans(): HasMany
    {
        return $this->hasMany(StudyPlan::class);
    }

    /**
     * Delete berkas materials saat subjects dihapus (cascade DB tidak memicu event model).
     */
    protected static function booted(): void
    {
        static::deleting(function (Subject $subject) {
            $subject->materials()->pluck('file_path')
                ->each(fn (string $path) => Storage::disk('local')->delete($path));
        });
    }

    /**
     * Persentase topics completed. Dihitung dari database, bukan angka statis.
     * Memakai hasil withCount bila tersedia agar tidak menambah query.
     */
    public function progressPercent(): int
    {
        $total = $this->topics_count ?? $this->topics()->count();

        if ($total === 0) {
            return 0;
        }

        $completed = $this->completed_topics_count
            ?? $this->topics()->where('status', TopicStatus::Completed)->count();

        return (int) round(($completed / $total) * 100);
    }

    public function completedTopicsCount(): int
    {
        return $this->completed_topics_count
            ?? $this->topics()->where('status', TopicStatus::Completed)->count();
    }
}
