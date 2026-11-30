<?php

namespace App\Models;

use App\Enums\ApplicationStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'internship_vacancy_id',
    'applicant_name',
    'applicant_email',
    'phone',
    'university',
    'major',
    'semester',
    'portfolio_url',
    'motivation',
    'status',
    'reviewed_by',
    'reviewed_at',
    'review_notes',
    'institution_id',
    'major',
    'semester',
    'phone',
    'notes',
])]
class InternshipApplication extends Model
{
    use HasFactory;

    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class);
    }
    
    protected function casts(): array
    {
        return [
            'semester' => 'integer',
            'status' => ApplicationStatus::class,
            'reviewed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function vacancy(): BelongsTo
    {
        return $this->belongsTo(InternshipVacancy::class, 'internship_vacancy_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
