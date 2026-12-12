<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Dentist extends Model
{
    protected $primaryKey = 'dentist_id';

    protected $fillable = [
        'user_id',
        'dentist_name',
        'specialization',
        'contact_information',
        'photo_path',
    ];

    /**
     * Where dentist photos are saved (config/filesystems.php "uploads" disk = public/uploads).
     */
    public const PHOTO_DISK = 'uploads';

    public const PHOTO_FOLDER = 'dentists';

    /**
     * Public link to the photo, or null when the dentist has none.
     */
    public function photoUrl(): ?string
    {
        return $this->photo_path ? asset('uploads/'.$this->photo_path) : null;
    }

    /**
     * Delete the photo file (used when it is replaced/removed or the dentist is deleted).
     */
    public function deletePhotoFile(): void
    {
        if ($this->photo_path) {
            Storage::disk(self::PHOTO_DISK)->delete($this->photo_path);
        }
    }

    /**
     * The login account of this dentist.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class, 'dentist_id', 'dentist_id');
    }

    public function treatmentRecords(): HasMany
    {
        return $this->hasMany(TreatmentRecord::class, 'dentist_id', 'dentist_id');
    }
}
