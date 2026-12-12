<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appointment extends Model
{
    protected $primaryKey = 'appointment_id';

    /** Status values. New bookings are "scheduled"; the dentist marks them "completed". */
    public const STATUS_SCHEDULED = 'scheduled';

    public const STATUS_COMPLETED = 'completed';

    protected $fillable = [
        'patient_id',
        'dentist_id',
        'appointment_date',
        'purpose_of_appointment',
    ];

    protected $attributes = [
        'status' => self::STATUS_SCHEDULED,
    ];

    protected function casts(): array
    {
        return [
            'appointment_date' => 'datetime',
            'completed_at' => 'datetime',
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

    public function isCompleted(): bool
    {
        return $this->status === self::STATUS_COMPLETED;
    }

    /**
     * Label + badge color shown everywhere (lists, dashboard, patient record).
     *
     * @return array{0: string, 1: string}
     */
    public function statusTag(): array
    {
        return match (true) {
            $this->isCompleted() => ['Completed', 'green'],
            $this->appointment_date->isToday() => ['Today', 'amber'],
            $this->appointment_date->isFuture() => ['Upcoming', 'blue'],
            default => ['Not completed', 'slate'],
        };
    }

    /**
     * Only the admin or the appointment's own dentist may mark it done (or undo it),
     * and only on or after the appointment day.
     */
    public function canBeCompletedBy(User $user): bool
    {
        $isOwnDentist = $user->isDentist()
            && (int) $this->dentist_id === (int) optional($user->dentist)->dentist_id;

        return ($user->isAdmin() || $isOwnDentist)
            && $this->appointment_date->copy()->startOfDay()->lte(today());
    }
}
