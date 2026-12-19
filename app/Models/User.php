<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'no_absen', 'school_class_id', 'email', 'password', 'avatar', 'quiz_points', 'is_admin'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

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
        ];
    }

    public function submissions()
    {
        return $this->hasMany(StudentSubmission::class);
    }

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class);
    }

    /**
     * Filter dari panel admin: ID kelas, atau "sekolah:<nama>" untuk semua kelas di satu sekolah.
     */
    public function scopeInKelas(Builder $query, ?string $filter): void
    {
        if (! $filter) {
            return;
        }

        if (str_starts_with($filter, 'sekolah:')) {
            $query->whereHas('schoolClass', fn ($q) => $q->where('school_name', substr($filter, 8)));
        } else {
            $query->where('school_class_id', $filter);
        }
    }
}
