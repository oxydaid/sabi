<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SchoolClass extends Model
{
    protected $fillable = [
        'school_name',
        'name',
        'code',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function label(): string
    {
        return "{$this->school_name} - {$this->name}";
    }

    public static function generateCode(): string
    {
        // Tanpa 0/O dan 1/I/L, karena siswa menyalin kode dari papan tulis.
        $letters = 'ABCDEFGHJKMNPQRSTUVWXYZ23456789';

        do {
            $code = '';
            for ($i = 0; $i < 5; $i++) {
                $code .= $letters[random_int(0, strlen($letters) - 1)];
            }
        } while (static::where('code', $code)->exists());

        return $code;
    }
}
