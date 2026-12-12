<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TreatmentRecord extends Model
{
    protected $primaryKey = 'record_id';

    protected $fillable = [
        'patient_id',
        'dentist_id',
        'treatment_type',
        'treatment_details',
        'treatment_date',
    ];

    protected function casts(): array
    {
        return [
            'treatment_date' => 'date',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class, 'patient_id', 'patient_id');
    }

    public function dentist(): BelongsTo
    {
        return $this->belongsTo(Dentist::class, 'dentist_id', 'dentist_id');
    }

    /**
     * Records a user may see: admins see all, dentists only their own, others none.
     * Usage: TreatmentRecord::visibleTo($user)->get()
     */
    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        if ($user->isAdmin()) {
            return $query;
        }

        if ($user->isDentist()) {
            return $query->where('dentist_id', optional($user->dentist)->dentist_id ?? 0);
        }

        return $query->whereRaw('1 = 0');
    }

    public function isVisibleTo(User $user): bool
    {
        return $user->isAdmin()
            || ($user->isDentist() && (int) $this->dentist_id === (int) optional($user->dentist)->dentist_id);
    }
}
