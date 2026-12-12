<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens;

    /** @use HasFactory<UserFactory> */
    use HasFactory;

    use HasProfilePhoto;
    use Notifiable;
    use TwoFactorAuthenticatable;

    /**
     * User roles (top to bottom access level).
     */
    public const ROLE_ADMIN = 'admin';

    public const ROLE_DENTIST = 'dentist';

    public const ROLE_EMPLOYEE = 'employee';

    public const ROLES = [
        self::ROLE_ADMIN => 'Admin',
        self::ROLE_DENTIST => 'Dentist',
        self::ROLE_EMPLOYEE => 'Employee',
    ];

    /**
     * Account status: new sign-ups are pending until an admin approves them.
     */
    public const STATUS_PENDING = 'pending';

    public const STATUS_ACTIVE = 'active';

    public const STATUS_REJECTED = 'rejected';

    public const STATUSES = [
        self::STATUS_PENDING => 'Pending',
        self::STATUS_ACTIVE => 'Active',
        self::STATUS_REJECTED => 'Rejected',
    ];

    /**
     * The attributes that are mass assignable.
     * "name" is the full name and is built from first_name + last_name.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'name',
        'username',
        'email',
        'password',
        'role',
        'status',
        'registration_details',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'profile_photo_url',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'registration_details' => 'array',
        ];
    }

    /**
     * Keep the full name in sync with first and last name.
     */
    protected static function booted(): void
    {
        static::saving(function (User $user) {
            if ($user->first_name || $user->last_name) {
                $user->name = trim($user->first_name.' '.$user->last_name);
            }
        });
    }

    /**
     * Build a unique username.
     *   Dentists:  "Juan" + "Dela Cruz" -> "juan@dentist" (then "juan.delacruz@dentist", "juan2@dentist", ...)
     *   Others:    "Juan" + "Dela Cruz" -> "juan.delacruz"  (then "juan.delacruz2", ...)
     * The "@dentist" part has no dot, so it is never mistaken for an email address at login.
     */
    public static function generateUsername(string $firstName, string $lastName, ?int $ignoreId = null, ?string $role = null): string
    {
        $clean = fn (string $value) => preg_replace('/[^a-z0-9]/', '', Str::lower(Str::ascii($value)));
        $first = $clean($firstName);
        $full = Str::limit(trim($first.'.'.$clean($lastName), '.') ?: 'user', 40, '');
        $suffix = $role === self::ROLE_DENTIST ? '@dentist' : '';

        $taken = fn (string $name) => static::where('username', $name)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists();

        $candidates = $suffix ? array_filter([$first ? $first.$suffix : null, $full.$suffix]) : [$full];
        foreach ($candidates as $candidate) {
            if (! $taken($candidate)) {
                return $candidate;
            }
        }

        $base = $suffix ? ($first ?: 'dentist') : $full;
        $counter = 2;
        while ($taken($base.$counter.$suffix)) {
            $counter++;
        }

        return $base.$counter.$suffix;
    }

    /* ---------- Role helpers ---------- */

    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isDentist(): bool
    {
        return $this->role === self::ROLE_DENTIST;
    }

    public function isEmployee(): bool
    {
        return $this->role === self::ROLE_EMPLOYEE;
    }

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst((string) $this->status);
    }

    /**
     * Name of this user's portal, e.g. "Dentist Portal".
     */
    public function portalName(): string
    {
        return config("clinic.portals.{$this->role}.portal", $this->roleLabel().' Portal');
    }

    public function roleLabel(): string
    {
        return self::ROLES[$this->role] ?? ucfirst((string) $this->role);
    }

    /**
     * Two-letter initials for avatars, e.g. "Juan Dela Cruz" -> "JD".
     */
    public function initials(): string
    {
        $first = $this->first_name ?: Str::before((string) $this->name, ' ');
        $last = $this->last_name ?: Str::afterLast((string) $this->name, ' ');

        return Str::upper(Str::substr($first, 0, 1).Str::substr($last, 0, 1));
    }

    /* ---------- Relationships ---------- */

    /**
     * The dentist record linked to this account (dentist users only).
     */
    public function dentist(): HasOne
    {
        return $this->hasOne(Dentist::class);
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }
}
