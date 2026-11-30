<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'division_id',
    'title',
    'slug',
    'description',
    'requirements',
    'location',
    'quota',
    'start_date',
    'end_date',
    'deadline',
    'status',
])]
class InternshipVacancy extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'quota' => 'integer',
            'start_date' => 'date',
            'end_date' => 'date',
            'deadline' => 'date',
        ];
    }

    public function period(): BelongsTo
{
    return $this->belongsTo(InternshipPeriod::class, 'internship_period_id');
}

    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class);
    }

    public function applications(): HasMany
    {
        return $this->hasMany(InternshipApplication::class);
    }

    public function scopeOpen(Builder $query): Builder
    {
        return $query->where('status', 'open')
            ->where(function (Builder $q): void {
                $q->whereNull('deadline')
                    ->orWhereDate('deadline', '>=', now()->toDateString());
            });
    }

    public function isOpen(): bool
    {
        if ($this->status !== 'open') {
            return false;
        }

        if ($this->deadline !== null && $this->deadline->lt(now()->startOfDay())) {
            return false;
        }

        return true;
    }
}
